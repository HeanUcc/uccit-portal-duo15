<?php

// This is the Form Request that holds the validation rules for adding AND editing a course (the same rules as Assignment 2):

// the code is 3 uppercase letters + 3 digits and unique, name and description are required, credits are a whole number 1-4 and prerequisites are optional.

// If a rule fails, Laravel sends the user back to the form with the error messages and what they typed.

// ASSIGNMENT 2 -> MAJOR PROJECT: this is the validate_course() function from my A2 includes/functions.php. There I checked the code with preg_match('/^[A-Z]{3}[0-9]{3}$/'),

// checked it was unique with a SELECT (leaving out the current id when editing), and checked the name, prerequisites, credits (1 to 4) and the description (at least 20 characters).

// In Laravel the same rules are written once here and used by BOTH the add and the edit pages, just like my shared admin/courses/form.php.

namespace App\Http\Requests; // form requests namespace

use Illuminate\Foundation\Http\FormRequest; // base class for Form Requests
use Illuminate\Validation\Rule;   // lets us build the unique rule

class CourseRequest extends FormRequest // validates create AND edit course forms (same rules as Assignment 2)
{
    public function authorize(): bool // who may submit this form?
    {
        return true; // the "auth" middleware on the routes already protects it
    }

    protected function prepareForValidation(): void // runs BEFORE the rules; in Assignment 2 add.php/edit.php did trim() and strtoupper() on the code first
    {
        $this->merge([ // replace the submitted values with the cleaned ones
            'code' => strtoupper(trim((string) $this->input('code', ''))), // same as A2: "itt307" becomes "ITT307" before the format check
        ]); // end of merge
    }
                // DOWN HERE IS ALOT OF THE VALIDATION FEATURES
    public function rules(): array // the validation rules
    {
        return [  // start of the list of rules (field name => its rules)
            'code' => [  // rules for the course code field
                'required',    // code is required
                'regex:/^[A-Z]{3}[0-9]{3}$/',                 // 3 UPPERCASE letters + 3 digits, e.g. ITT307
                Rule::unique('courses', 'code')->ignore($this->route('course')), // unique, ignoring itself when editing
            ],
            'name' => ['required', 'string', 'max:150'], // name required (max 150 as in A2)
            'credits' => ['required', 'integer', 'between:1,4'], // whole number 1 to 4
            'prerequisites' => ['nullable', 'string', 'max:255'], // optional
            'description' => ['required', 'string', 'min:20'], // description required AND at least 20 characters (A2 validate_course() rule)
        ]; 
    }

    public function messages(): array // friendly error text
    {
        return [  // start of the custom error messages (field.rule => text)
            'code.regex' => 'The code must be three uppercase letters followed by three digits (e.g. ITT307).', // regex error
           
            'credits.between' => 'Credits must be a whole number from 1 to 4.', // credits error
            
            'code.unique' => 'That course code is already in use.', // the validation message we used in Assignment 2 validate_course()
            
            'name.required' => 'Course name is required.',          // validation message we used in Assignment 2
            
            'name.max' => 'Course name must not exceed 150 characters.', // validation message we used in Assignment 2
            
            'prerequisites.max' => 'Prerequisites must not exceed 255 characters.', // validation message we used in Assignment 2
            
            'description.required' => 'Course description is required.', // validation message we used in Assignment 2
            
            'description.min' => 'Course description must contain at least 20 characters.', // validation message we used in Assignment 2
        ];  
    }
}
