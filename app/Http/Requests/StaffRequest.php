<?php

// This is the Form Request that holds the validation rules for adding a staff member, including the photo upload rules:

// the photo is required and must be a JPG or PNG no bigger than 2 MB (the same as Assignment 2).

// ASSIGNMENT 2 -> MAJOR PROJECT: these are the checks that were inside my admin/staff/add.php: name pattern and max 150, position max 120, phone with 7 to 15 digits, email max 190,

// and the photo (required, JPG or PNG, real MIME type checked, 2 MB limit). Laravel's file rules replace my finfo / UPLOAD_ERR_ / filesize code.

namespace App\Http\Requests; // form requests namespace

use Illuminate\Foundation\Http\FormRequest; // the base class

class StaffRequest extends FormRequest // validates the add-staff form including the photo upload
{
    public function authorize(): bool // protected by auth middleware on the route
    {
        return true; // allow
    }

    public function messages(): array // the error wording from Assignment 2's staff/add.php
    {
        return [  // start of the custom messages
            'name.regex' => 'Enter a valid name using letters, spaces, hyphens and apostrophes.', // validation message we used in Assignment 2
            'position.max' => 'Enter a position of no more than 120 characters.', // validation message we used in Assignment 2
            'email.email' => 'Enter a valid email address of no more than 190 characters.', // validation message we used in Assignment 2
            'photo.required' => 'A staff photo is required.', // validation message we used in Assignment 2
            'photo.max' => 'The photo must be greater than 0 bytes and must not exceed 2 MB.', // validation message we used in Assignment 2
            'photo.mimes' => 'Only genuine JPG and PNG image files are accepted.', // validation message we used in Assignment 2
            'photo.mimetypes' => 'Only genuine JPG and PNG image files are accepted.', // validation message we used in Assignment 2
        ];  
    }

    public function rules(): array // validation rules
    {
        return [  // start of the rules list
            'name' => ['required', 'string', 'max:150', "regex:/^[\p{L}]+(?:[ '-][\p{L}]+)*$/u"], // name required, max 150, letters/spaces/hyphens/apostrophes only (A2 staff/add.php pattern)
            
            'position' => ['required', 'string', 'max:120'], // position required, max 120 characters (A2 limit, same as the staff.position column)
            
            'phone' => [ // phone required with the A2 checks
                'required', 'string', 'max:30',   // required, max 30 characters
                'regex:/^\+?[0-9\s().-]+$/',        // only digits, spaces, brackets, dots, hyphens and an optional leading + (A2 pattern)
                function ($attribute, $value, $fail) {      // extra custom rule: A2 also counted the digits
                    $digits = strlen(preg_replace('/\D/', '', (string) $value)); // keep only the digits and count them
                    if ($digits < 7 || $digits > 15) {            // A2 rule: 7 to 15 digits
                        $fail('Enter a valid phone number containing 7 to 15 digits.'); // same wording as A2
                    } 
                },
            ], 
            'email' => ['required', 'email', 'max:190'], // valid email (same as A2)
            
            'photo' => ['required', 'file', 'mimes:jpg,jpeg,png', 'mimetypes:image/jpeg,image/png', 'max:2048'], // REQUIRED like in A2 ("A staff photo is required"): JPG/PNG only, max 2 MB (2048 KB)
        ];  
    }
}
