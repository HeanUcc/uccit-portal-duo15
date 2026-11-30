{{-- This is the HOME SCREEN. It shows the welcome banner and one card for every feature (directory, courses, admissions, social media, contact the HOD),
     so each feature is just one tap. It is the Laravel version of my Assignment 2 index.php. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my index.php from Assignment 2. The welcome text and the cards are the same; I added the Admissions and Social Media cards so every feature is one tap away. --}}

@extends('layouts.portal') {{-- this uses the shared layout (header, footer, FAB, PWA tags) and fill in its content area --}}

@section('title', 'Welcome') {{--this is text for the browser tab title --}}

@section('content') {{-- everything between here and the end of the section goes into the layout's content area --}}
<section class="hero"> <!--the big welcome panel (styled by .hero in portal.css) -->
    <p class="eyebrow">Department of Information Technology</p> <!-- small label above the heading -->
    <h1>Welcome Future Innovators!</h1> <!--the main heading from a2 -->
    <h1>Innovate. Iterate. Create.</h1> <!-- the slogan heading from a2 -->
    <p>One portal, but endless possibilities. Everything you need to navigate your journey in the world of information tecnology.</p> <!-- intro text -->
    <div class="hero-actions"> <!-- holds the two main buttons -->
        
        <a class="button" href="{{ route('courses.index') }}">Explore Our Courses</a> <!-- route() builds the URL from the route's name -->
        
        <a class="button" href="{{ route('admissions') }}">Admission Information</a> <!-- link to the admissions page -->
    
    </div> 

</section> <!-- end of the hero panel (my A2 index.php had this same welcome banner at the top) -->

{{-- A2: my index.php had the staff, courses and contact cards. The Admissions and Social Media cards are new in this project, and I marked them below. --}}

<section class="grid three"> <!-- responsive grid of feature cards -->
    
    <article class="card"> <!-- card 1 staff directory -->
        <h2>Faculty Members &amp; Staff</h2> <!-- card heading, same as the staff card in my A2 index.php -->
        <p>Get to meet the people who fosters learning and development.</p> <!-- card text, my own A2 wording -->
        <a href="{{ route('staff.index') }}">View Directory →</a> <!-- goes to the directory -->
    </article> 
    
    <article class="card"> <!-- card 2 courses -->
        <h2>Courses</h2> <!-- card heading, same as the courses card in my A2 index.php -->
        <p>Browse the department's courses, credits and the prerequisites.</p> <!-- card text, my own A2 wording -->
        <a href="{{ route('courses.index') }}">Browse Courses →</a> <!-- goes to the course list -->
    </article> 
    
    <article class="card"> <!-- card 3 admissions -->
        <h2>Admissions</h2> <!-- Admissions heading for the new card that we added (A2 had no Admissions card) -->
        <p>Find out how to apply to the IT Department at UCC.</p> <!-- new card text -->
        <a href="{{ route('admissions') }}">Admissions Info →</a> <!-- goes to admissions -->
    </article> 
    
    <article class="card"> <!-- card 4 social media -->
        <h2>Social Media</h2> <!-- NEW card heading (A2 had no Social Media card) -->
        <p>See the latest from UCC on Facebook, X and Instagram.</p> <!-- NEW card text -->
        <a href="{{ route('social') }}">View Feeds →</a> <!-- goes to the social media page -->
    </article> 
    
    <article class="card"> <!-- card 5 contact the HOD -->
        <h2>Contact the HOD</h2> <!-- card heading, same as the contact card in my A2 index.php -->
        <p>You can send a message to the Head of Department (HOD) by filling out our contact form.</p> <!-- card text, my own Assignment 2 wording -->
        <a href="{{ route('contact.create') }}">Contact us →</a> <!-- goes to the contact form -->
    </article> 

</section> 
@endsection {{-- end of the content section --}}
