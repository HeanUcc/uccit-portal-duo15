{{-- This is the ADMIN page with the form for editing an existing course. It posts to the update action using the PUT method. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/courses/edit.php (the page around the shared form, filled in with the saved course). --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Edit Course') {{-- browser tab title --}}

@section('content') {{-- start of content --}}

<section class="page-heading"><p class="eyebrow">Administration</p><h1>Edit {{ $course->code }}</h1></section> <!-- heading showing which course is being edited -->

<form class="form-card" method="POST" action="{{ route('admin.courses.update', $course) }}" novalidate> <!-- POST to the update route for THIS course -->
    @csrf @method('PUT') {{-- security token + tell Laravel this POST is really a PUT (an update) --}}
    @include('admin.courses._form') {{-- shared fields; $course exists here so the fields are pre-filled --}}

</form> <!-- end of form -->
@endsection {{-- end of content --}}
