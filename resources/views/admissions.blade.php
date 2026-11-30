{{-- This is the ADMISSIONS page. It shows the admission guidance text from my Assignment 2 and the buttons to UCC's requirements page,
     UCC's online application page and UCC's website. The links come from config/portal.php. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admissions.php with the same text. The new part is a button to the UCC application page, a link to UCC's requirements page and a short "what to have ready" list. --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Admissions') {{-- browser tab title --}}

@section('content') {{-- start of content --}}

<section class="page-heading"> <!-- heading block -->
    <p class="eyebrow">Join the department</p> <!-- small label -->
    <h1>Admissions</h1> <!-- main heading -->
    <p>Your journey in Information Technology, starts here.</p> <!-- tagline -->

</section> 

<article class="card detail-card"> <!-- card with the admission information -->

    <h2>General admission support</h2> <!-- card heading, the wording is from my A2 admissions.php -->
    <p>Applicants must review the current programme entry requirements, application deadlines and the supporting document requirements,that are published by the University of the Commonwealth Caribbean (UCC).</p> <!-- intro paragraph -->
    
    {{-- A2: this list is the guidance text from my admissions.php, kept word for word. --}}
    
    <ul> <!-- our assignment 2 original list of steps -->
        <li>Please review the admission requirements for the programme of interest.</li> <!-- step 1 of my A2 admissions guidance -->
        <li>Prepare academic transcripts and other requested supporting documents.</li> <!-- step 2 of my A2 guidance -->
        <li>Complete the online application and submit all the required information.</li> <!-- step 3 of my A2 guidance -->
        <li>Contact UCC Admissions Department directly if more clarification is needed.</li> <!-- step 4 of my A2 guidance -->
    
    </ul> <!-- end of my A2 steps list -->
    
    <h2>What to have ready</h2> <!-- this is are some requirements i used from the UCC's online application page -->
    <ul> <!-- the list of documents needed -->
        <li>Your National ID, where possible.</li> 
        <li>Your qualifications, for example CSEC, GCE, CAPE, SSC, NCTVET certificates or an Associate Degree.</li> <!-- the accepted qualifications listed by UCC -->
        <li>Certified copies of your academic qualifications and your birth certificate (certified by a Justice of the Peace or notary public).</li> <!-- this is a certification note from UCC -->
        <li>A non-refundable application fee is paid when you submit the application.</li> <!-- this is the fee note from UCC -->
    
    </ul> 
    
    <p><strong>Important:</strong> Please be aware that the entry requirements may change. Please confirm the current requirements with the university before you apply.</p> <!-- a warning note for the user -->
    
    {{-- A2: admissions.php had only the last button (the link to the UCC website). The two buttons above it are NEW in the Major Project. --}}
    
    <a class="button" href="{{ config('portal.requirements_url') }}" target="_blank" rel="noopener noreferrer">View admission requirements</a> <!--here is the new link to the UCC's official requirements page, read from config/portal.php -->
   
    <a class="button" href="{{ config('portal.application_url') }}" target="_blank" rel="noopener noreferrer">Apply online at UCC</a> <!-- config() reads the link from config/portal.php; target=_blank opens a new tab -->
    
    <a class="button" href="{{ config('portal.ucc_url') }}" target="_blank" rel="noopener noreferrer">Click here to visit UCC website</a> <!-- link to UCC's website; rel=noopener is a security best practice for new-tab links -->

</article> <!-- end of the admissions card -->
@endsection {{-- end of content --}}
