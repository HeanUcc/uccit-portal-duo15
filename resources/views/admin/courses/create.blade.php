{{-- This is the ADMIN page with the blank form for adding a new course. It posts to the store action of the resource controller. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/courses/add.php (the page around the shared form, with the "Add Course" heading). --}}

@extends('layouts.portal') {{-- for my layout layout --}}

@section('title', 'Add Course') {{-- for the browser tab title --}}

@section('content') {{-- start of content --}}

<section class="page-heading"><p class="eyebrow">Administration</p><h1>Add Course</h1></section> <!-- the page heading -->

<form class="form-card" method="POST" action="{{ route('admin.courses.store') }}" novalidate> <!-- POST to the store route; novalidate lets OUR server messages show -->
    @csrf {{-- hidden security token --}}
    @include('admin.courses._form') {{-- pulls in the shared form fields from _form.blade.php --}}
</form> <!-- end of form -->
@endsection {{-- end of content --}}
