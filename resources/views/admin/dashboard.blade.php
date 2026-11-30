{{-- This is the ADMIN DASHBOARD. It welcomes the logged-in user by name and gives three options: manage courses, manage staff and view messages.
     It is the Laravel version of my Assignment 2 admin/dashboard.php, which showed "Welcome, (name)" using $_SESSION['user_name'] and linked to the same three sections.
     In Laravel the name comes from Auth::user() and the page is protected by the auth middleware in routes/web.php (in A2, includes/auth.php did that). --}}

@extends('layouts.portal') {{-- the layout from assignment 2 header.php + footer.php) --}}

@section('title', 'Admin Dashboard') {{-- browser tab title (A2: $pageTitle = 'Admin Dashboard') --}}

@section('content') {{-- start of content --}}

<section class="page-heading"> <!-- for the admin page headings -->
    <p class="eyebrow">Administration</p> <!--label -->
    <h1>Welcome, {{ Auth::user()->name }}</h1> <!-- the logged-in user's name, escaped by the double curly braces (A2: e($_SESSION['user_name'])) -->
    <p>Use the options below to manage departmental portal information.</p> <!-- same info as A2 -->

</section> 

{{-- ALL THE OPTIONS THE ADMIN CAN CHOOSE (same three cards as A2) --}}

<div class="grid three"> <!-- for the responsive card grid -->
    
    <article class="card"><h2>Courses</h2><p>Add, edit and remove course information.</p><a href="{{ route('admin.courses.index') }}">Manage Courses →</a></article> <!-- A2: admin/courses/index.php -->
    
    <article class="card"><h2>Staff</h2><p>Add staff members and manage directory photographs.</p><a href="{{ route('admin.staff.index') }}">Manage Staff →</a></article> <!-- A2: admin/staff/index.php -->
    
    <article class="card"><h2>Messages</h2><p>Read submissions sent through Contact the HOD.</p><a href="{{ route('admin.messages.index') }}">View Messages →</a></article> <!-- A2: admin/messages/index.php -->

</div> 
@endsection {{-- end of content --}}
