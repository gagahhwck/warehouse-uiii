<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactUsController extends Controller
{
    public function index()
    {
        return view('content.contact-us.index');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name'    => ['required'],
            'email'   => ['required', 'email:dns'],
            'subject' => ['required'],
            'message' => ['required']
        ]);

        $mail_data = [
            'recipient' => 'no-reply@uiii.ac.id',
            'fromEmail' => session('user')->email,
            'fromName'  => session('user')->name,
            'subject'   => $request->subject,
            'body'      => $request->message
        ];

        Mail::send('contact-us.email-template', $mail_data, function ($message) use ($mail_data) {
            $message->to($mail_data['recipient'])
                ->from($mail_data['fromEmail'], $mail_data['fromName'])
                ->subject($mail_data['subject']);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'message has been sent'
        ], 200);
    }
}
