<?php

// This is the Form Request that holds the validation rules for the Contact the HOD form (the same rules as Assignment 2):

// the name, email (valid) and subject are required, and the message must be 10 to 1000 characters.

// ASSIGNMENT 2 -> MAJOR PROJECT: these are the checks that were inside my contact.php: the name (letters, spaces, hyphens and apostrophes, max 150), a valid email (filter_var, max 190),

// the subject (max 200) and the message (10 to 1,000 characters). The error messages below are the same ones I showed beside each field in Assignment 2.

namespace App\Http\Requests; // form requests namespace

use Illuminate\Foundation\Http\FormRequest; // base class

class ContactMessageRequest extends FormRequest // validates the Contact the HOD form
{
    public function authorize(): bool // anyone (public) may send a message
    {
        return true; // allow all
    }

    public function messages(): array // the error wording from Assignment 2's contact.php, shown beside each field
    {
        return [  // start of the custom messages
            'name.required' => 'Please enter your name.', // validation message we used in Assignment 2
            
            'name.max' => 'Your name must not exceed 150 characters.', // validation message we used in Assignment 2
            
            'name.regex' => 'Please enter a valid name using letters, spaces, hyphens and apostrophes.', // validation message we used in Assignment 2
            
            'email.required' => 'Enter a valid email address (maximum 190 characters).', // validation message we used in Assignment 2
            
            'email.email' => 'Enter a valid email address (maximum 190 characters).', // validation message we used in Assignment 2
            
            'email.max' => 'Enter a valid email address (maximum 190 characters).', // validation message we used in Assignment 2
            
            'subject.required' => 'Please enter a subject.', // validation message we used in Assignment 2
            
            'subject.max' => 'Your subject must not exceed 200 characters.', // validation message we used in Assignment 2
            
            'message.required' => 'Your message must contain 10 to 1,000 characters.', // validation message we used in Assignment 2
            
            'message.min' => 'Your message must contain 10 to 1,000 characters.', // validation message we used in Assignment 2
            
            'message.max' => 'Your message must contain 10 to 1,000 characters.', // validation message we used in Assignment 2
        ];  // end of the messages list
    }

    public function rules(): array // Assignment 2 rules
    {
        return [  // start of the rules list
            'name' => ['required', 'string', 'max:150', "regex:/^[\p{L}]+(?:[ '-][\p{L}]+)*$/u"], // name required (max 150 as in A2) + only letters, spaces, hyphens and apostrophes (A2 contact.php pattern)
            
            'email' => ['required', 'email', 'max:190'], // for a valid email, max 190 (as in Assignment 2)
            
            'subject' => ['required', 'string', 'max:200'],// A subject is required, max 200 (as in A2)
            
            'message' => ['required', 'string', 'min:10', 'max:1000'], // 10 to 1000 characters
        ];  // end of the rules list
    }
}
