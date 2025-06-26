<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class ContactController extends Controller
{
    public function index(){
        return Inertia::render('Contact');
    }

    public function mail(ContactRequest $request){
        $validatedData = $request->validated();
        Mail::to('tbeatz.feb@gmail.com')->send(new ContactMessage($validatedData['email'], $validatedData['subject'], $validatedData['message']));
        return to_route('contact')->with('message', 'Mail Sent Successfully!');
    }
}
