<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Mail gönder
        Mail::to('info@flexairtechnologies.co.uk')->send(new ContactMail(
            $request->name,
            $request->email,
            $request->subject,
            $request->message
        ));

        return response()->json(['message' => 'Message sent successfully!'], 200);
    }
}
