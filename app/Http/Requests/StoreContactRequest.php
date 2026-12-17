<?php

namespace App\Http\Requests;

use App\Rules\ExistingEmail;
use Illuminate\Foundation\Http\FormRequest;

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $emailRules = ['bail', 'required', 'string', 'email:rfc', 'max:255'];

        // Avoid spending DNS/SMTP latency on honeypot bot submissions.
        if (! $this->filled('website')) {
            $emailRules[] = new ExistingEmail;
        }

        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => $emailRules,
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
            'website' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? $this->stripHeaderControlChars($this->name) : $this->name,
            'email' => is_string($this->email) ? $this->stripHeaderControlChars($this->email) : $this->email,
            'subject' => is_string($this->subject) ? $this->stripHeaderControlChars($this->subject) : $this->subject,
            'message' => is_string($this->message)
                ? trim((string) preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]+/', '', $this->message))
                : $this->message,
        ]);
    }

    private function stripHeaderControlChars(string $value): string
    {
        return trim((string) preg_replace('/[\r\n\x00-\x1F\x7F]+/', ' ', $value));
    }
}
