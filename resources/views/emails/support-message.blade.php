@component('mail::message')
# New Support Message

**From:** {{ $message->name }} ({{ $message->email }})  
**Subject:** {{ $message->subject }}  
**Date:** {{ $message->created_at->format('M d, Y H:i A') }}

---

## Message

{{ $message->message }}

---

@if($message->user_id)
**User ID:** {{ $message->user_id }}  
**User Email:** {{ $message->user()->first()?->email ?? 'N/A' }}
@else
**Guest Message** (Not logged in)
@endif

@component('mail::button', ['url' => route('admin.support.show', $message->id)])
View in Admin Panel
@endcomponent

Thanks,  
{{ config('app.name') }}
@endcomponent
