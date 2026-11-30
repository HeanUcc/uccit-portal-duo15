{{-- This is the ADMIN page with the form for adding a staff member, including the photo upload. enctype=multipart/form-data is REQUIRED for file uploads. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is the form of my admin/staff/add.php (enctype multipart/form-data and the JPG/PNG photo input are the same as A2). --}}

@extends('layouts.portal') {{-- used for the  layout --}}

@section('title', 'Add Staff Member') {{-- used for the browser tab title --}}

@section('content') {{-- the start of the content --}}

<section class="page-heading"><p class="eyebrow">Administration</p><h1>Add Staff Member</h1></section> <!-- the page heading -->

<form class="form-card" method="POST" action="{{ route('admin.staff.store') }}" enctype="multipart/form-data" novalidate> <!-- this is the multipart/form-data is what lets a file be sent -->
    @csrf {{-- a hidden security token --}}

    {{-- A2: my add.php had these same four text fields. The rules (name letters only, position max 120, phone 7 to 15 digits, email max 190) are now in StaffRequest. --}}
   
    @foreach (['name' => 'Full name', 'position' => 'Position', 'phone' => 'Phone number', 'email' => 'Email address'] as $field => $label) {{-- builds the 4 text inputs from this list instead of repeating the same HTML 4 times --}}
        <label for="{{ $field }}">{{ $label }}</label> {{-- label text --}}
        <input id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}"> {{-- input named after the field; old() keeps what they typed --}}
        @error($field) <small class="error">{{ $message }}</small> @enderror {{-- the error for this field --}}
   
    @endforeach
    
    {{-- A2: add.php also required a JPG or PNG photo of at most 2 MB. The StaffRequest enforces that now. --}}
   
    <label for="photo">Photo (JPG or PNG, maximum 2 MB, required)</label> <!-- the label for the photo picker -->
    
    <input id="photo" name="photo" type="file" accept="image/jpeg,image/png"> <!-- this file picker; accept only suggests types, the Form Request really enforces them -->
    
    @error('photo') <small class="error">{{ $message }}</small> @enderror {{-- photo error (wrong type or too big) --}}
    
    <button class="button" type="submit">Add staff member</button> <!-- the submit button -->
    
    <a class="button button-light" href="{{ route('admin.staff.index') }}">Cancel</a> <!-- to cancel and go back -->

</form> 
@endsection {{-- end of content --}}
