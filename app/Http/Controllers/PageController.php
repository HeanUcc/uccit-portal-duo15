<?php

// This is the controller for the simple pages that need no database: the home screen, admissions and the social media page.
// A controller is like a 'middle man' (the C in MVC): the route calls it, it prepares the data, then it returns a Blade view.

// ASSIGNMENT 2 -> MAJOR PROJECT: in Assignment 2 each of these pages was its own file: index.php (the homepage with the navigation links) and admissions.php (the public admissions information page).

// Now one controller holds a method for each page, and the routes in routes/web.php point to them. The new social media page is only part of the Major Project.

namespace App\Http\Controllers; // controllers namespace

class PageController extends Controller // simple static-ish pages
{
    // A2: index.php (set $pageTitle = 'Welcome', then included header.php and footer.php). Now the layout does that for me.
    public function home() // home screen with the feature menu
    {
        return view('home'); // render resources/views/home.blade.php
    }

    // A2: admissions.php (the admissions information and the link to the UCC website).
    public function admissions() // admissions information page
    {
        return view('admissions'); // render admissions view
    }

    // NEW in the Major Project (no Assignment 2 file): shows UCC's Facebook, X and Instagram inside the app.
    public function social() // social media page with embeds
    {
        return view('social'); // render social view
    }
}
