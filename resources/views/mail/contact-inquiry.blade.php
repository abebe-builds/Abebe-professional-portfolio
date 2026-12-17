New portfolio inquiry received

Name: {{ $contactMessage->name }}
Email: {{ $contactMessage->email }}
Subject: {{ $contactMessage->subject }}

Message:
{{ $contactMessage->message }}

---
Received: {{ $contactMessage->created_at?->toDateTimeString() }}
IP: {{ $contactMessage->ip_address ?? 'unknown' }}
