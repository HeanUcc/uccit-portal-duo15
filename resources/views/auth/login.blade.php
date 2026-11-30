{{-- This is the STAFF LOGIN page. It REPLACES the Breeze login view, so the login page uses our portal layout (the same header, footer, Email FAB and PWA tags as every other page).
    
The form posts to Breeze's 'login' route, which checks the email and password against the users table (the seeded admin).
     
It has the Laravel "Remember me" checkbox and my Assignment 2 "Remember my email" checkbox. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/login.php form. The checks that A2 did in PHP (password_verify, session_regenerate_id, the general "email address or password is incorrect" message that does not say which was wrong) --}}

{{-- are now done by Laravel's login, so this file is only the form. The Remember my email cookie is handled by RememberEmailLoginController. --}}

@extends('layouts.portal') {{-- for the shared layout --}}

@section('title', 'Staff Login') {{-- for the browser tab title --}}

@section('content') {{-- the start of the content --}}

<section class="page-heading"> <!-- heading block -->
    <p class="eyebrow">Administration</p> <!-- the small label -->
    <h1>Staff Login</h1> <!-- main heading -->
    <p>Only departmental staff can manage courses, staff and messages.</p> <!--the explanation to public users -->
</section> 

<form class="form-card" method="POST" action="{{ route('login') }}" novalidate> <!-- POST to Breeze's login route; novalidate lets our server messages show -->
    @csrf {{-- hidden security token Laravel requires on every POST form --}}

    {{-- A2: my admin/login.php had these same email and password fields. The checks happen inside Laravel now. --}}
   
    <label for="email">Email address</label> <!-- email label -->
    <input id="email" type="email" name="email" value="{{ old('email', request()->cookie('remember_email')) }}" autocomplete="username" autofocus> <!-- old() keeps the email after a failed login; otherwise the email saved in the remember_email cookie is pre-filled (A2: $rememberedEmail) -->
    @error('email') <small class="error">{{ $message }}</small> @enderror {{-- general error (does not say which field was wrong, like Assignment 2) --}}

    <label for="password">Password</label> <!-- password label -->
    <input id="password" type="password" name="password" autocomplete="current-password"> <!-- password input (hidden characters, never re-filled) -->
    @error('password') <small class="error">{{ $message }}</small> @enderror {{-- password error --}}

    <label for="remember_me"> <!-- label wrapping the checkbox -->
        <input id="remember_me" type="checkbox" name="remember" style="width:auto"> Remember me <!-- Laravel's remember-me option (keeps me signed in) -->
    </label> <!-- end of the Remember me label -->

    <label for="remember_email"> <!-- NEW: the Assignment 2 checkbox -->
        <input id="remember_email" type="checkbox" name="remember_email" value="1" style="width:auto" @checked(old('email') ? old('remember_email') : request()->cookie('remember_email')) > Remember my email for 30 days <!-- saves ONLY the email in a cookie (never the password); ticked automatically when the cookie exists, like A2 -->
    </label> <!-- end of the Remember my email label (my A2 checkbox) -->

    <button class="button" type="submit">Log in</button> <!-- submit button -->
</form> 
@endsection {{-- the end of the content --}}
