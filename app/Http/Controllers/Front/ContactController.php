<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Mail\Contactmail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function sendContactForm(ContactRequest $request)
    {
        
        if(!$request->validated()) {
            return response()->json(['errors' => $request->errors()], 422);
        }

        // Here you can handle the contact form submission,
        // such as sending an email or storing the message in the database.
        $mailData=[
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'subject'=>$request->subject,
            'message'=>$request->message,
        ];

        Mail::to('admin@example.com')->send(new Contactmail($mailData));

        return response()->json(['status'=>true,'message' => 'Contact form submitted successfully.'], 200);
    }
}
