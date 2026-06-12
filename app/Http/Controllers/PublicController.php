<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class PublicController extends Controller
{
    public function contacts()
    {
        return view('contacts');
    }

    public function sendMail(Request $request)
    {
        $userData = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ];

        Mail::to($userData['email'])->send(new ContactMail($userData));

        return redirect()->route('contacts')->with('success', 'Messaggio inviato! Controlla la tua casella.');
    }
}