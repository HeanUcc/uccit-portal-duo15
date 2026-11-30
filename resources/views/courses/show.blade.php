{{-- This is the COURSE DETAILS page for ONE course (code, name, credits, prerequisites, description).

The controller found the course from the id in the URL using route model binding, so $course is ready to use. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is the HTML part of my course.php. Same details as A2 (code, credits, prerequisites with "None listed" when empty, description). The "Course not found" message of A2 is now Laravel's 404 page. --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', $course->code) {{-- for the browser tab title which is the course code --}}

@section('content') {{-- for starting the  content --}}

<section class="page-heading"> <!-- for the heading block -->
    <p class="eyebrow">Course details</p> <!-- the small label -->
    <h1>{{ $course->name }}</h1> <!-- the course name as the main heading -->
</section> 

{{-- in assignment 2 my course.php looked the course up by the id in the URL and showed "Course not found" if it was missing. Laravel does that lookup and the 404 page now. --}}

<article class="card detail-card"> <!-- for the card holding the details -->
    
    <p><span class="badge">{{ $course->code }}</span></p> <!-- course code badge -->
    <p><strong>Credits:</strong> {{ $course->credits }}</p> <!--thecourse credits -->
    <p><strong>Prerequisites:</strong> {{ $course->prerequisites ?: 'None listed' }}</p> <!-- ?: means "if empty, show None listed", the same details as my A2 course.php -->
    <p><strong>Description:</strong> {{ $course->description }}</p> <!-- the full description -->
    <a class="button" href="{{ route('courses.index') }}">← Back to courses</a> <!-- the button to go back to the list -->

</article> 
@endsection {{-- end of content --}}
