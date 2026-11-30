{{-- This is the CONTACT THE HOD page. It shows the form (name, email, subject, message). The form posts to ContactController@store,
     
    where the ContactMessageRequest validates it; the errors are shown beside each field and old() keeps what the user typed.
     
    (It is my Assignment 2 contact.php, but Laravel now does the validating and saving.) --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is the form part of my contact.php. The fields and labels are the same. @csrf replaces my hidden csrf_token input, old() replaces e($fields['name']) and @error replaces if (isset($errors['name'])). --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Contact the HOD') {{-- browser tab title --}}

@section('content') {{-- start of content --}}

<section class="page-heading"> <!-- heading block -->
    <p class="eyebrow">Get in touch with us</p> <!-- small label -->
    <h1>Contact the HOD</h1> <!-- main heading -->
    <p>Please complete the form below, by filling out all fields.</p> <!-- instructions -->

</section> 

<form class="form-card" method="POST" action="{{ route('contact.store') }}" novalidate> <!-- POST to the store route; novalidate turns off browser checks so OUR server-side messages show -->
    @csrf {{-- adds a hidden security token; Laravel rejects the form without it (replaces A2's csrf_token field) --}}

    {{-- in our Assignment 2 the contact.php had these same four fields with the same labels (name, email, subject, message). --}}
    <label for="name">Full name</label> <!-- label linked to the input by id -->
    <input id="name" name="name" value="{{ old('name') }}" required> <!-- old('name') puts back what the user typed after an error -->
    @error('name') <small class="error">{{ $message }}</small> @enderror {{-- shows the name error right under the field --}}

    <label for="email">Email address</label> <!-- email label -->
    <input id="email" type="email" name="email" value="{{ old('email') }}" required> <!-- the email input -->
    @error('email') <small class="error">{{ $message }}</small> @enderror {{-- email error --}}

    <label for="subject">Subject</label> <!-- subject label -->
    <input id="subject" name="subject" value="{{ old('subject') }}" required> <!-- the subject input -->
    @error('subject') <small class="error">{{ $message }}</small> @enderror {{-- subject error --}}

    {{-- in our Assignment 2 the contact.php required a message of 10 to 1000 characters. ContactMessageRequest keeps that rule. --}}
    <label for="message">Message</label> <!-- message label -->
    <textarea id="message" name="message" rows="7" required>{{ old('message') }}</textarea> <!-- message box (10 to 1000 characters) -->
    @error('message') <small class="error">{{ $message }}</small> @enderror {{-- message error --}}

    <button class="button" type="submit">Send message</button> <!-- submit button -->

</form> <!-- end of the form (my A2 contact.php had this same form, but PHP checked and saved it) -->
@endsection {{-- end of content --}}
