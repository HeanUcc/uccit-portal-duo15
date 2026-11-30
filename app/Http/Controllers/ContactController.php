<?php

// This is the controller for the Contact the HOD page. create() shows the form and store() saves a submitted message to the messages table.

// The validation happens BEFORE store() runs, because it is done by the ContactMessageRequest Form Request.

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my contact.php from Assignment 2. That file handled the POST, checked every field, kept what the user typed and saved a valid message to the messages table.

// In Laravel the form is shown by create(), the checking is done by the ContactMessageRequest (same rules as A2), and store() only saves the message.

namespace App\Http\Controllers; // controllers namespace

use App\Http\Requests\ContactMessageRequest; // our validation class
use App\Models\Message;  //the  Message model

class ContactController extends Controller // Contact the HOD
{
    // A2: the part of contact.php that showed the empty form ($fields = ['name' => '', ...]).
    public function create() // show the empty form
    {
        return view('contact'); //this will render the contact view
    }

    // A2: $model->create($fields) after all the validation passed. Laravel validates BEFORE this method runs, and old() brings back the entered values if there is an error.
    public function store(ContactMessageRequest $request) // Laravel validates BEFORE this runs
    {
        // A2: $model->create($fields); only the validated fields are saved.
        Message::create($request->validated()); // save only the validated fields to messages table
       
        // A2: $success = true and the page showed "Thank you for contacting the HOD. Your message has been submitted." Now the message is flashed into the session instead.
        return redirect()->route('contact.create') // go back to the form
            ->with('success', 'Thank you for contacting the HOD. Your message has been submitted.'); // flash confirmation
    }
}
