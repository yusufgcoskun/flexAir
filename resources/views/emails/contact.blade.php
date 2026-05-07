@component('mail::message')

# New Contact Form Submission

**Name:** {{ $name }}  
**Email:** {{ $email }}  
**Subject:** {{ $subject }}  

**Message:**  
{{ $message }}

--  
This message was sent from the contact form on your website.

Regards,  
{{ config('app.name') }}

@endcomponent