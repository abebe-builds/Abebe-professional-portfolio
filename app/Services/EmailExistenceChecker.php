<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class EmailExistenceChecker
{
    public const STATUS_VALID = 'valid';

    public const STATUS_INVALID = 'invalid';

    public const STATUS_UNCERTAIN = 'uncertain';

    /**
     * Exact reserved or known disposable/throwaway email domains.
     *
     * @var list<string>
     */
    private const DISPOSABLE_OR_RESERVED_DOMAINS = [
        'example.com',
        'example.org',
        'example.net',
        'test.com',
        'localhost',
        'localhost.localdomain',
        'mailinator.com',
        'guerrillamail.com',
        'guerrillamail.net',
        'guerrillamail.org',
        'sharklasers.com',
        'yopmail.com',
        'yopmail.fr',
        'tempmail.com',
        'temp-mail.org',
        '10minutemail.com',
        '10minutemail.net',
        'trashmail.com',
        'trashmail.net',
        'throwawaymail.com',
        'getnada.com',
        'dispostable.com',
        'fakeinbox.com',
        'maildrop.cc',
        'mintemail.com',
        'moakt.com',
        'mytemp.email',
    ];

    /**
     * Reserved TLDs per RFC 2606 / RFC 6761.
     *
     * @var list<string>
     */
    private const RESERVED_TLDS = [
        '.invalid',
        '.example',
        '.test',
        '.localhost',
    ];

    /**
     * Domain-parking MX hostnames that accept all RCPT TO probes without real mailboxes.
     *
     * @var list<string>
     */
    private const PARKED_MX_SUFFIXES = [
        'above.com',
        'sedoparking.com',
        'bodis.com',
        'parkingcrew.net',
        'hugedomains.com',
        'afternic.com',
        'dan.com',
        'parklogic.com',
        'domainparking.com',
    ];

    /**
     * Determine whether an email address appears to exist without blocking uncertain cases.
     *
     * @return 'valid'|'invalid'|'uncertain'
     */
    public function check(string $email): string
    {
        $email = trim(strtolower($email));
        if ($email === '' || strpbrk($email, "\r\n\0<> ") !== false) {
            return self::STATUS_INVALID;
        }

        $atPos = strrpos($email, '@');

        if ($atPos === false) {
            return self::STATUS_INVALID;
        }

        $domain = substr($email, $atPos + 1);
        if ($domain === '') {
            return self::STATUS_INVALID;
        }

        $cacheKey = 'email_check:'.hash('sha256', $email);
        $cached = Cache::get($cacheKey);
        if (is_string($cached) && in_array($cached, [self::STATUS_VALID, self::STATUS_INVALID], true)) {
            return $cached;
        }

        $mxHosts = [];

        if (config('portfolio.email_verification.dns_check', true)) {
            if ($this->isReservedOrDisposableDomain($domain)) {
                Cache::put($cacheKey, self::STATUS_INVALID, now()->addMinutes(5));

                return self::STATUS_INVALID;
            }

            $dnsResult = $this->resolveMailHosts($domain);
            if ($dnsResult['status'] === self::STATUS_INVALID) {
                Cache::put($cacheKey, self::STATUS_INVALID, now()->addMinutes(5));

                return self::STATUS_INVALID;
            }
            if ($dnsResult['status'] === self::STATUS_UNCERTAIN) {
                return self::STATUS_UNCERTAIN;
            }
            $mxHosts = $dnsResult['hosts'];
        }

        $apiKey = (string) config('portfolio.email_verification.zerobounce_api_key', '');
        if ($apiKey !== '') {
            $apiStatus = $this->checkWithZeroBounce($email, $apiKey);
            if ($apiStatus !== self::STATUS_UNCERTAIN) {
                Cache::put($cacheKey, $apiStatus, now()->addMinutes(10));

                return $apiStatus;
            }
        }

        if (config('portfolio.email_verification.smtp_probe', true) && $mxHosts !== []) {
            $smtpStatus = $this->probeSmtpMailbox($email, $mxHosts[0]);
            if ($smtpStatus !== self::STATUS_UNCERTAIN) {
                Cache::put($cacheKey, $smtpStatus, now()->addMinutes(5));
            }

            return $smtpStatus;
        }

        return self::STATUS_UNCERTAIN;
    }

    public function isReservedOrDisposableDomain(string $domain): bool
    {
        $domain = rtrim(strtolower(trim($domain)), '.');

        foreach (self::RESERVED_TLDS as $tld) {
            if (str_ends_with($domain, $tld) || $domain === ltrim($tld, '.')) {
                return true;
            }
        }

        foreach (self::DISPOSABLE_OR_RESERVED_DOMAINS as $blocked) {
            if ($domain === $blocked || str_ends_with($domain, '.'.$blocked)) {
                return true;
            }
        }

        return false;
    }

    public function isParkedMailHost(string $mxHost): bool
    {
        $mxHost = rtrim(strtolower(trim($mxHost)), '.');

        foreach (self::PARKED_MX_SUFFIXES as $suffix) {
            if ($mxHost === $suffix || str_ends_with($mxHost, '.'.$suffix)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Resolve explicit MX records for the target domain, rejecting MX-less or parked-only domains.
     *
     * @return array{status: 'valid'|'invalid'|'uncertain', hosts: list<string>}
     */
    protected function resolveMailHosts(string $domain): array
    {
        $asciiDomain = function_exists('idn_to_ascii')
            ? (idn_to_ascii($domain, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46) ?: $domain)
            : $domain;

        $mxRecords = @dns_get_record($asciiDomain, DNS_MX);

        if (is_array($mxRecords) && $mxRecords !== []) {
            usort($mxRecords, fn (array $a, array $b): int => ($a['pri'] ?? 0) <=> ($b['pri'] ?? 0));

            $hosts = array_values(array_filter(
                array_map(fn (array $record): string => (string) ($record['target'] ?? ''), $mxRecords),
                fn (string $host): bool => $host !== '' && $host !== '.',
            ));

            if ($hosts === []) {
                // RFC 7505 "Null MX" (target ".") explicitly declares the domain accepts no email.
                return ['status' => self::STATUS_INVALID, 'hosts' => []];
            }

            $activeHosts = array_values(array_filter(
                $hosts,
                fn (string $host): bool => ! $this->isParkedMailHost($host),
            ));

            if ($activeHosts === []) {
                return ['status' => self::STATUS_INVALID, 'hosts' => []];
            }

            return ['status' => self::STATUS_VALID, 'hosts' => $activeHosts];
        }

        // Only reject an MX-less domain when DNS itself is confirmed reachable (fail-open offline).
        if ($this->isNetworkDnsAvailable()) {
            return ['status' => self::STATUS_INVALID, 'hosts' => []];
        }

        return ['status' => self::STATUS_UNCERTAIN, 'hosts' => []];
    }

    protected function isNetworkDnsAvailable(): bool
    {
        $probe = @dns_get_record('gmail.com', DNS_MX);

        return is_array($probe) && $probe !== [];
    }

    /**
     * Optional ZeroBounce API check (free 100/month when configured in .env).
     *
     * @return 'valid'|'invalid'|'uncertain'
     */
    protected function checkWithZeroBounce(string $email, string $apiKey): string
    {
        try {
            $response = Http::timeout(3)
                ->acceptJson()
                ->get('https://api.zerobounce.net/v2/validate', [
                    'api_key' => $apiKey,
                    'email' => $email,
                ]);

            if (! $response->successful()) {
                return self::STATUS_UNCERTAIN;
            }

            $status = strtolower((string) $response->json('status', ''));

            return match ($status) {
                'invalid', 'do_not_mail' => $this->isDefinitiveZeroBounceReject($status, (string) $response->json('sub_status', ''))
                    ? self::STATUS_INVALID
                    : self::STATUS_UNCERTAIN,
                'valid' => self::STATUS_VALID,
                default => self::STATUS_UNCERTAIN,
            };
        } catch (\Throwable) {
            return self::STATUS_UNCERTAIN;
        }
    }

    protected function isDefinitiveZeroBounceReject(string $status, string $subStatus): bool
    {
        if ($status === 'invalid') {
            return true;
        }

        return in_array(strtolower($subStatus), ['disposable', 'toxic', 'mailbox_not_found', 'no_dns_entries'], true);
    }

    /**
     * Perform a fast, fail-open SMTP RCPT TO handshake against the primary MX host.
     *
     * @return 'valid'|'invalid'|'uncertain'
     */
    protected function probeSmtpMailbox(string $email, string $mxHost): string
    {
        $mxHost = rtrim(trim($mxHost), '.');
        if (
            $mxHost === ''
            || strpbrk($email, "\r\n\0<> ") !== false
            || preg_match('/^[a-z0-9.-]+$/i', $mxHost) !== 1
            || $mxHost === 'localhost'
            || str_ends_with(strtolower($mxHost), '.local')
        ) {
            return self::STATUS_UNCERTAIN;
        }

        $timeout = max(0.5, (float) config('portfolio.email_verification.smtp_timeout', 1.5));
        $fp = @stream_socket_client("tcp://{$mxHost}:25", $errno, $errstr, $timeout);

        if (! $fp) {
            return self::STATUS_UNCERTAIN;
        }

        try {
            $seconds = (int) floor($timeout);
            $microseconds = (int) round(($timeout - $seconds) * 1_000_000);
            stream_set_timeout($fp, $seconds, $microseconds);

            $banner = $this->readSmtpResponse($fp);
            if (! str_starts_with($banner, '220')) {
                return self::STATUS_UNCERTAIN;
            }

            $heloHost = parse_url((string) config('app.url', 'http://localhost'), PHP_URL_HOST) ?: 'localhost';
            $ehlo = $this->sendSmtpCommand($fp, "EHLO {$heloHost}");
            if (! str_starts_with($ehlo, '250')) {
                $helo = $this->sendSmtpCommand($fp, "HELO {$heloHost}");
                if (! str_starts_with($helo, '250')) {
                    return self::STATUS_UNCERTAIN;
                }
            }

            $sender = (string) config('mail.from.address', 'verify@localhost');
            if ($sender === '' || $sender === 'hello@example.com') {
                $sender = "verify@{$heloHost}";
            }

            $mailFrom = $this->sendSmtpCommand($fp, "MAIL FROM:<{$sender}>");
            if (! str_starts_with($mailFrom, '250')) {
                return self::STATUS_UNCERTAIN;
            }

            $rcpt = $this->sendSmtpCommand($fp, "RCPT TO:<{$email}>");
            $this->sendSmtpCommand($fp, 'QUIT');

            return $this->interpretRcptResponse($rcpt);
        } catch (\Throwable) {
            return self::STATUS_UNCERTAIN;
        } finally {
            @fclose($fp);
        }
    }

    /**
     * Interpret an SMTP RCPT TO response conservatively (fail-open unless mailbox nonexistence is explicit).
     *
     * @return 'valid'|'invalid'|'uncertain'
     */
    public function interpretRcptResponse(string $response): string
    {
        $normalized = strtolower(trim($response));

        if ($normalized === '') {
            return self::STATUS_UNCERTAIN;
        }

        if (str_starts_with($normalized, '250') || str_starts_with($normalized, '251')) {
            return self::STATUS_VALID;
        }

        // Only reject on 550/551/553 when enhanced status or message explicitly indicates a nonexistent/unknown mailbox.
        if (preg_match('/^(550|551|553)\b/', $normalized) === 1) {
            // Policy/IP/spam blocks (e.g. 5.7.1) must NOT falsely reject real visitors.
            if (str_contains($normalized, '5.7.')) {
                return self::STATUS_UNCERTAIN;
            }

            $explicitIndicators = [
                '5.1.1',
                '5.1.0',
                '5.1.6',
                'does not exist',
                'no such user',
                'user unknown',
                'unknown user',
                'recipient rejected',
                'invalid recipient',
                'mailbox unavailable',
                'mailbox not found',
                'nosuchuser',
                'account disabled',
            ];

            foreach ($explicitIndicators as $indicator) {
                if (str_contains($normalized, $indicator)) {
                    return self::STATUS_INVALID;
                }
            }
        }

        return self::STATUS_UNCERTAIN;
    }

    /**
     * @param  resource  $fp
     */
    protected function sendSmtpCommand($fp, string $command): string
    {
        @fwrite($fp, $command."\r\n");

        return $this->readSmtpResponse($fp);
    }

    /**
     * @param  resource  $fp
     */
    protected function readSmtpResponse($fp): string
    {
        $response = '';

        while (($line = @fgets($fp, 512)) !== false) {
            $response .= $line;
            if (strlen($line) < 4 || $line[3] === ' ') {
                break;
            }
        }

        return $response;
    }
}
