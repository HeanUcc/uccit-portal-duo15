{{-- This is the PUBLIC FACULTY/STAFF DIRECTORY page. It loops through every staff member sent by StaffDirectoryController
     and shows their photo (or the placeholder), position, a tel: link to dial and a mailto: link to email. (It is my Assignment 2 staff.php.) --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is the HTML part of my staff.php. The photo-or-placeholder check, the tel: link (preg_replace removes everything except digits and +) and the mailto: link are the same ideas as A2. --}}

@extends('layouts.portal') {{-- this is the shared layout --}}

@section('title', 'Faculty and Staff') {{-- browser tab title --}}

@section('content') {{-- start of this page's content --}}

<section class="page-heading"> <!-- page heading block -->
    <p class="eyebrow">Team work makes the dream work</p> <!-- small label -->
    <h1>Faculty &amp; Staff Directory</h1> <!-- main heading -->
    <p>Feel free to contact our departmental team members using the details below.</p> 

</section> 

@if ($staff->isEmpty()) {{-- if the database returned no staff at all... --}}
    <div class="notice">Staff information will be published here soon.</div> <!-- ...show this message instead -->
@else {{-- otherwise show the staff cards --}}
<div class="grid three"> <!-- responsive card grid -->
    @foreach ($staff as $person) {{-- repeat the card below once for each staff member --}}
    
    <article class="card staff-card"> {{-- one card per person --}}
        {{-- A2: staff.php had this same photo-or-placeholder check as a PHP if. Here it is @if and @else. --}}
        @if ($person->photo_url) {{-- does this member have a photo? --}}
            <img class="staff-photo" src="{{ $person->photo_url }}" alt="Photo of {{ $person->name }}" loading="lazy"> {{-- yes: show it (alt text helps screen readers) --}}
        @else {{-- no photo: show the Assignment 2 placeholder --}}
            <div class="photo-placeholder" aria-label="No photo available">IT Lecturer</div> {{-- the placeholder box from my A2 staff.php, shown when a staff member has no photo --}}
        @endif {{-- end of the photo check --}}
        <h2>{{ $person->name }}</h2> {{-- double curly braces ESCAPE the text (same job as htmlspecialchars in Assignment 2) --}}
        <p class="muted">{{ $person->position }}</p> {{-- job title --}}
        {{-- A2: staff.php used preg_replace to keep only digits and + so the phone number can be dialled. I kept the same idea here. --}}
        <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $person->phone) }}">{{ $person->phone }}</a></p> {{-- tel: link; preg_replace removes dashes/spaces so the phone can dial --}}
        {{-- A2: staff.php had this same mailto: link. --}}
        <p><a href="mailto:{{ $person->email }}">{{ $person->email }}</a></p> {{-- mailto: link opens the email app --}}
    
    </article> {{-- end of this staff card --}}
    @endforeach {{-- end of the staff loop --}}

</div> 
@endif {{-- end of the empty check --}}
@endsection {{-- end of content section --}}
