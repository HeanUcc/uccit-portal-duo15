{{-- This is the SOCIAL MEDIA page. It shows the UCC's real Facebook, X (Twitter) and Instagram accounts INSIDE the app using each platform's official embed (an iframe or widget script).
     The account addresses come from config/portal.php. The embeds need internet, so each one also has a normal link that opens the account directly. --}}

{{-- It will use the official embeds from Facebook, X and Instagram, so the feeds are viewed inside the app. --}}

@extends('layouts.portal') {{-- will use the shared layout --}}

@section('title', 'Social Media') {{-- for the browser tab title --}}

@section('content') {{-- here start of content --}}

<section class="page-heading"> <!-- heading block -->
    <p class="eyebrow">Stay connected</p> <!-- small label -->
    
    <h1>UCC on Social Media</h1> <!-- here for the main heading -->
    
    <p>Here are the official UCC social media feeds you can visit.
    
    </p> 

</section> <!-- end of the heading block -->

{{-- NEW: there was no social media page in our Assignment 2, but I reused my A2 .card styles for each feed card. --}}
<div class="social-grid"> <!-- responsive grid with one card per platform -->
    <article class="card"> <!-- FACEBOOK card -->
        
        <h2><i class="fa-brands fa-facebook"></i> Facebook</h2> <!-- heading with Font Awesome icon -->
        <iframe class="embed-frame" title="UCC on Facebook" loading="lazy"
            src="https://www.facebook.com/plugins/page.php?href={{ urlencode(config('portal.facebook_url')) }}&tabs=timeline&width=340&height=520&small_header=true&adapt_container_width=true">
        
        </iframe> <!-- Facebook's official Page Plugin; urlencode makes the address safe inside a URL -->
        <p><a href="{{ config('portal.facebook_url') }}" target="_blank" rel="noopener">Open @uccjamaica on Facebook →</a></p> <!-- the direct link -->
    
    </article> <!-- end of the Facebook card -->

    <article class="card"> <!--for the X (TWITTER) card -->
        
        <h2><i class="fa-brands fa-x-twitter"></i> X (Twitter)</h2> <!-- heading with icon -->
        <a class="twitter-timeline" data-height="520" href="{{ config('portal.x_url') }}">Posts by @uccjamaica</a> <!-- the X's script (below) turns this link into a live feed -->
        <script async src="https://platform.twitter.com/widgets.js"></script> <!-- X's official widget script -->
        <p><a href="{{ config('portal.x_url') }}" target="_blank" rel="noopener">Open @uccjamaica on X →</a></p> <!--the  direct link -->
    
    </article> <!-- end of the X card -->

    <article class="card"> <!--FOR THE INSTAGRAM card -->
        <h2><i class="fa-brands fa-instagram"></i> Instagram</h2> <!-- heading with icon -->
        <iframe class="embed-frame" title="UCC on Instagram" loading="lazy"
            src="https://www.instagram.com/{{ config('portal.instagram_handle') }}/embed"></iframe> {{-- Instagram's official profile embed --}}
        <p><a href="https://www.instagram.com/{{ config('portal.instagram_handle') }}" target="_blank" rel="noopener">Open @uccjamaica on Instagram →</a></p> <!--the  direct link -->
    
    </article> <!-- end of the Instagram card -->

</div> <!-- end of the grid -->

<p class="muted">If a feed is blocked by your browser's privacy settings, use the link under it to open the account directly.</p> <!-- a help text for the user -->
@endsection {{-- end of content --}}
