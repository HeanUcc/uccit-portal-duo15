<?php

// This is the admin controller for the dashboard, the page the staff land on after logging in. It just shows the welcome page with the three admin options.
// It is the Laravel version of my Assignment 2 admin/dashboard.php, which welcomed the user by name and linked to courses, staff and messages.

// (Same job as Assingment 2 admin/dashboard.php; see the view resources/views/admin/dashboard.blade.php for the page itself.)

namespace App\Http\Controllers\Admin; // admin controllers namespace

use App\Http\Controllers\Controller; // base controller

class DashboardController extends Controller // the admin dashboard
{
    public function index() // GET /dashboard
    {
        return view('admin.dashboard'); // show resources/views/admin/dashboard.blade.php (the user's name comes from Auth::user() inside the view)
    }
}
