@component('mail::message')
# We've Replied to Your Support Message

Hi {{ $message->name }},

Thank you for contacting us. We've reviewed your message and here's our response:

---

## Your Original Message

**Subject:** {{ $message->subject }}

{{ $message->message }}

---

## Our Reply

{{ $message->admin_reply }}

---

@component('mail::button', ['url' => route('support.show', $message->id)])
View Full Conversation
@endcomponent

If you have any follow-up questions, feel free to reply to this email or visit our support center.

Thanks,  
{{ config('app.name') }} Support Team
@endcomponent
