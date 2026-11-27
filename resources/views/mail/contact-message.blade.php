<x-mail::message>
# New project inquiry

**Name:** {{ $contactMessage->name }}
**Email:** {{ $contactMessage->email }}
@if ($contactMessage->company)
**Company:** {{ $contactMessage->company }}
@endif
@if ($contactMessage->country)
**Country:** {{ $contactMessage->country }}
@endif
@if ($contactMessage->service)
**Interested in:** {{ $contactMessage->service }}
@endif
@if ($contactMessage->budget)
**Budget:** {{ $contactMessage->budget }}
@endif

<x-mail::panel>
{{ $contactMessage->message }}
</x-mail::panel>

Reply to this email to respond directly.
</x-mail::message>
