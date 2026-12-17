<?php

return [
    'owner' => [
        'name' => 'Abebe Getachew',
        'role' => 'Aspiring Software Engineer & Full-Stack Developer',
        'location' => 'Kombolcha, Ethiopia',
        'timezone' => 'EAT · UTC+3',
        'email' => env('PORTFOLIO_CONTACT_EMAIL', 'abebewubi1125@gmail.com'),
        'phone' => env('PORTFOLIO_CONTACT_PHONE', '0970128268'),
    ],

    'education' => [
        'degree' => 'BSc in Software Engineering',
        'institution' => 'Wollo University — Kombolcha Institute of Technology (KIOT)',
        'status' => 'Fourth-year student',
        'expected_graduation' => '2028',
    ],

    'venture' => [
        'role' => 'Co-founder',
        'organization' => 'Blaze Technology',
    ],

    'capabilities' => [
        'core' => [
            'PHP',
            'Laravel',
            'Vue.js',
            'JavaScript',
            'HTML',
            'CSS',
            'MySQL',
        ],
        'additional' => [
            'Python',
        ],
        'growing_interests' => [
            'AI engineering',
            'Cloud technologies',
            'Modern software engineering practices',
        ],
    ],

    'socials' => [
        'github' => [
            'label' => 'GitHub',
            'handle' => 'abebe-builds',
            'url' => 'https://github.com/abebe-builds',
        ],
        'telegram' => [
            'label' => 'Telegram',
            'handle' => '@abebedev',
            'url' => 'https://t.me/abebedev',
        ],
        'tiktok' => [
            'label' => 'TikTok',
            'handle' => '@riseandcode.wub',
            'url' => 'https://www.tiktok.com/@riseandcode.wub',
        ],
        'linkedin' => [
            'label' => 'LinkedIn',
            'handle' => 'blaze_dev',
            'url' => null,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Optional CV Document
    |--------------------------------------------------------------------------
    | Serves the uploaded PDF when enabled and present at the configured public path.
    */
    'cv' => [
        'enabled' => (bool) env('PORTFOLIO_CV_ENABLED', true),
        'public_path' => env('PORTFOLIO_CV_PATH', 'cv/abebe-getachew-cv.pdf'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Email Existence Verification (Fail-Open)
    |--------------------------------------------------------------------------
    | Rejects only confirmed nonexistent domains or mailboxes. Any uncertain
    | result (timeout, greylisting, catch-all, or blocked port 25) is allowed.
    */
    'email_verification' => [
        'dns_check' => (bool) env('PORTFOLIO_EMAIL_DNS_CHECK', true),
        'smtp_probe' => (bool) env('PORTFOLIO_EMAIL_SMTP_PROBE', true),
        'smtp_timeout' => (float) env('PORTFOLIO_EMAIL_SMTP_TIMEOUT', 1.5),
        'zerobounce_api_key' => env('ZEROBOUNCE_API_KEY'),
    ],
];
