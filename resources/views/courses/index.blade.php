{{-- This is the PUBLIC COURSE LIST. It shows one card per course (code, name, credits) read from the database, each with a link to that course's details page.

(It is my Assignment 2 courses.php.) --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is the HTML part of my courses.php (the course cards with the code badge, name, credits and the "View course details" link). --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Courses') {{-- for whichever browser tab title --}}

@section('content') {{-- start of the page content --}}

<section class="page-heading"> <!-- the heading blockvused -->
    <p class="eyebrow">What we teach</p> <!-- the small label -->
    <h1>Courses</h1> <!-- the main heading displaying -->
    <p>Select a course to see its full details.</p> <!-- navigation details forthe user -->
</section>

<div class="grid three"> <!-- the responsive card grid -->
    
    {{-- A2: my courses.php used a foreach to print one card per course. @foreach does that here. --}}
    @foreach ($courses as $course) {{-- repeat for every course sent by the controller --}}
    
    <article class="card"> {{-- one card per course --}}
        
        <span class="badge">{{ $course->code }}</span> {{-- for the course code shown as a small badge --}}
        
        <h2>{{ $course->name }}</h2> {{-- the course name --}}
        
        <p>{{ $course->credits }} credits</p> {{-- the number of credits --}}
        
        <a href="{{ route('courses.show', $course) }}">View details →</a> {{-- passing the whole $course makes Laravel put its id in the URL (route model binding) --}}
    
    </article> {{-- end of this course card --}}
    
    @endforeach 

</div> 
@endsection {{-- end of content --}}
