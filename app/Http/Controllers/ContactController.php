<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact(Request $request)
    {
        $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ], [
            'subject' => 'Subject Must Required',
            'message' => 'Message Must Required',
        ]);
        $contact = new Contact();
        $contact->user_id = session('user_id');
        $contact->name = session('user_name');
        $contact->user_email = session('user_email');
        $contact->user_subject = $request->subject;
        $contact->user_message = $request->message;
        $contact->save();
        return redirect('/Contact')->with('Complete', 'Your Message Send Succesfully. Thanks for Contacting us!');
    }
}
