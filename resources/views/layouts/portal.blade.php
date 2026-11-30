{{-- This is the MASTER LAYOUT. Every page extends this file, so the header, navigation, footer, Email FAB and the PWA tags are written ONCE here.
     
It links the stylesheet, adds the PWA head tags (PwaHead) and the service worker script (RegisterServiceWorkerScript), and shows the extra admin links only to a logged-in user.

It is the Laravel version of my Assignment 2 header.php + footer.php. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this one file combines my three A2 include files: includes/header.php (the <head>, stylesheet, Font Awesome and the crimson header with the student icon), --}}

{{-- includes/navigation.php (the menu links) and includes/footer.php (the footer with the year). In A2 every page did require header.php ... require footer.php; now every page just @extends this layout. --}}


<!DOCTYPE html> <!-- tells the browser this is an HTML5 page -->
<html lang="en"> <!-- start of the page; lang helps screen readers and search engines -->
<head> <!-- the head holds information ABOUT the page (not shown on screen) -->
    
    <meta charset="UTF-8"> <!-- character encoding so all symbols display correctly -->
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- makes the page fit phone screens (mobile-first) -->
    
    <meta name="description" content="Department of Information Technology Student Portal"> <!-- description search engines can show -->
    
    <title>@yield('title', 'IT Department Portal') | IT Department</title> <!-- yield = each page supplies its own title; the second value is the default -->
    
    {{-- A2: <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>">. portal.css is my A2 style.css plus the new FAB/social styles. --}}
    
    <link rel="stylesheet" href="{{ asset('css/portal.css') }}"> <!-- asset() builds the URL of a file inside the public folder -->
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"> <!-- Font Awesome icons (same as Assignment 2) -->
    
    @PwaHead {{-- erag/laravel-pwa: adds the manifest link, theme colour and icons that make the app installable --}}

</head> <!-- end of head -->

<body> <!-- the body which holds everything that is visible on the page -->

<header class="site-header"> <!-- the crimson header bar from Assignment 2 -->
    <div class="container header-inner"> <!-- this centres the header content -->
        <a class="brand" href="{{ route('home') }}"> <!-- the brand/logo area; clicking it goes to the home page -->
            <i class="fa-solid fa-user-graduate student-icon"></i> <!-- graduation cap icon from Font Awesome -->
            IT Department <span>Student Portal</span> {{-- brand name; the span is styled differently in the CSS --}}
        </a> <!-- end of brand link -->

        {{-- A2: includes/navigation.php had Home, Staff, Courses, Admissions, Contact HOD and Staff Login. I added Social Media and the admin links that only appear after login. --}}
        
        <nav class="main-nav" aria-label="Main navigation"> <!-- the navigation menu; aria-label helps screen readers -->
            
            <a href="{{ route('home') }}">Home</a> <!-- route('home') turns the route NAME into its URL -->
            
            <a href="{{ route('staff.index') }}">Faculty &amp; Staff</a> <!-- link to the staff directory -->
            
            <a href="{{ route('courses.index') }}">Courses</a> <!--the link to the course list -->
            
            <a href="{{ route('admissions') }}">Admissions</a> <!-- link to admissions -->
            
            <a href="{{ route('social') }}">Social Media</a> <!-- the link to the social media page -->
            
            <a href="{{ route('contact.create') }}">Contact the HOD</a> <!-- link to the contact form -->
            
            @auth {{-- everything until the else only appears for a LOGGED-IN user (the admin) --}}
                
                <a href="{{ route('dashboard') }}">Dashboard</a> <!-- admin dashboard (A2 admin/dashboard.php) -->
                
                <a href="{{ route('admin.courses.index') }}">Manage Courses</a> <!--the admin course list -->
                
                <a href="{{ route('admin.staff.index') }}">Manage Staff</a> <!--the admin staff list -->
                
                <a href="{{ route('admin.messages.index') }}">Messages</a> <!--the admin messages list -->
                
                <form class="nav-form" method="POST" action="{{ route('logout') }}"> <!-- logging out must be a POST for security -->
                    
                    @csrf {{-- hidden security token Laravel requires on every POST form --}}
                    <button class="nav-button" type="submit">Logout ({{ Auth::user()->name }})</button> <!-- Auth::user() is the logged-in user, so we show their name -->
                
                </form> <!-- end of logout form -->
            
            @else {{-- otherwise the visitor is NOT logged in --}}
                <a href="{{ route('login') }}">Staff Login</a> <!-- show the login link instead -->
            @endauth {{-- end of the logged-in check --}}
        
        </nav> <!--the end of navigation -->
    
    </div> <!--end of header-inner -->

</header> <!--end of header -->

{{--in our Assignment 2 each page sat between require header.php and require footer.php. Now @yield marks where each page goes. --}}

<main class="container page-content"> <!-- the main area where each page's content appears -->
    @if (session('success')) {{-- if the previous action stored a success message in the session... --}}
        <div class="alert-success" role="status">{{ session('success') }}</div> <!-- ...show it (role=status lets screen readers announce it) -->
    @endif {{-- end of the success message check --}}
    @yield('content') {{-- each page's own content is inserted right here --}}

</main> 

{{-- Assignment 2 includes/footer.php (the footer message and the year). --}}

<footer class="site-footer"> <!-- for the footer from Assignment 2 -->
    <div class="container"> <!-- centres the footer text like in A2 -->
        <p>&copy; {{ date('Y') }} Department of Information Technology. All rights reserved.</p> <!-- date('Y') prints the current year automatically -->
    
    </div> 

</footer> 

{{-- this part is new for this major project , which is The Email FAB. Assignment 2 dont have a floating button. --}}
{{-- the Email FAB (floating action button) will be displayed on every page because it lives in the layout. Tapping it will point to sending an email to the HOD. --}}

<a class="fab" href="mailto:{{ config('portal.hod_email') }}?subject=Enquiry%20from%20the%20IT%20Portal" aria-label="Email the HOD" title="Email the HOD"> <!--it is a mailto link that opens the email app -->
    
    {{-- I got this envelope icon from Font Awesome (the "envelope solid" icon, Font Awesome Free 7.3.1, license: fontawesome.com/license/free), just like the graduation cap icon in my header. 
    I pasted it in as an inline SVG instead of using the fa-envelope class because the font version showed a broken box, and an SVG always loads and also works offline. --}}
    
    <!-- the icon was drawn on a 640 x 640 grid, so I kept that viewBox; aria-hidden because the link already has an aria-label -->
    <svg class="fab-icon" viewBox="0 0 640 640" aria-hidden="true" focusable="false"> 
        
        <!-- the solid envelope shape; fill="currentColor" makes it use the button's crimson text colour -->
        <path fill="currentColor" d="M112 128C85.5 128 64 149.5 64 176C64 191.1 71.1 205.3 83.2 214.4L291.2 370.4C308.3 383.2 331.7 383.2 348.8 370.4L556.8 214.4C568.9 205.3 576 191.1 576 176C576 149.5 554.5 128 528 128L112 128zM64 260L64 448C64 483.3 92.7 512 128 512L512 512C547.3 512 576 483.3 576 448L576 260L377.6 408.8C343.5 434.4 296.5 434.4 262.4 408.8L64 260z"/> 
    
    </svg>

</a> 

@RegisterServiceWorkerScript {{-- erag/laravel-pwa: adds the script that registers the service worker (offline support) --}}

</body> 

</html> 
