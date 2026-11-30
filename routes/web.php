<?php

// This file contains the routes for the entire website. It connects each URL,
// such as /courses or /admin/staff, to the controller method responsible for handling it.
// It also defines which routes require users to log in and includes the JSON API route.

// This file replaces the separate PHP page files we used in Assignment 2.
// Instead of each page handling its own URL, Laravel manages all website URLs in this file.

// In our Assignment 2, the visitors accessed pages using PHP file names such as staff.php,
// courses.php, and course.php?id=3. In this Major Project, each of the URLs are connected
// to a specific controller method using Laravel's routing system.
// The auth middleware replaces the login checks that were previously included
// at the top of each administration page using includes/auth.php.

use App\Http\Controllers\Admin\CourseController as AdminCourseController;  // This will import the controller that manages courses in the administration section.

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController; // This will import the controller that displays the administration dashboard.

use App\Http\Controllers\Admin\MessageController as AdminMessageController; // This will import the controller that manages submitted contact messages.

use App\Http\Controllers\Admin\StaffController as AdminStaffController;  // This will import the controller that manages staff records.

use App\Http\Controllers\Api\CourseApiController;  // This will import the controller that provides course information through the JSON API.

use App\Http\Controllers\ContactController;  // This will import the controller that handles the contact form.

use App\Http\Controllers\CourseController;  // This will import the controller that displays course information to public visitors.

use App\Http\Controllers\PageController;      // This will import the controller that handles the home, admissions, and social pages.

use App\Http\Controllers\ProfileController;     // This will import the controller that manages user profile pages.

use App\Http\Controllers\StaffDirectoryController;   // This will import the controller that displays the public staff directory.

use Illuminate\Support\Facades\Route;        // This will import Laravel's Route class to define website URLs.

//DOW HERE IS THE PUBLIC ROUTES SECTION
// These routes are available to visitors without requiring them to log in.
 // They replace the public PHP pages we used in Assignment 2, including the home,
    // staff, courses, admissions, and contact pages. The social page is added in this Major Project.

Route::get('/', [PageController::class, 'home'])->name('home');     // Displays the website's home page.

Route::get('/staff', [StaffDirectoryController::class, 'index'])->name('staff.index');  // Displays the public staff directory.

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index'); // Displays the list of available courses.

// Replaces the Assignment 2 course.php?id=3 URL with a cleaner URL such as /courses/3.

// Laravel uses the {course} parameter to identify and retrieve the requested course.
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show'); // Displays the details of a selected course.

Route::get('/admissions', [PageController::class, 'admissions'])->name('admissions'); // Displays information about admissions.

Route::get('/social', [PageController::class, 'social'])->name('social'); // Displays the website's social media page.

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create'); // Displays the contact form.

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');  // Processes and saves a submitted contact message.

//HERE IS THE JSON API

//This will define the route that allows other applications to retrieve a course information in JSON format.

Route::get('/api/courses', [CourseApiController::class, 'index'])->name('api.courses'); // Retrieves and returns all courses as JSON data.

// HERE IS THE AUTH-PROTECTED

// This route will display the administration dashboard after a user logs in.

// The auth middleware replaces the login protection previously used in Assignment 2.

Route::get('/dashboard', [AdminDashboardController::class, 'index']) // Connects the dashboard URL to the dashboard controller method.
    ->middleware('auth')->name('dashboard');  // Allows only logged-in users to access the dashboard.

  // In Assignment 2, each of the administration page included the includes/auth.php to check whether

// the user was logged in. This middleware group applies the same protection to all
  
// administration routes, so each route is protected automatically.

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () { // Requires users to log in before accessing any route in the admin section.

    Route::redirect('/', '/dashboard')->name('index');                          // Redirects visitors from /admin to the dashboard.
    
    Route::resource('courses', AdminCourseController::class)->except(['show']); // Creates the standard administration routes for adding, viewing, editing, and deleting courses, excluding the public show route.

    //Thisnwill replace the Assignment 2 staff administration pages.
    
    //  It provides the routes needed to display staff, show the add form,
    
    // save a new staff member, and delete an existing staff member.
    
    Route::resource('staff', AdminStaffController::class)->only(['index', 'create', 'store', 'destroy']); // Defines the routes for listing, adding, saving, and deleting staff records.

    // Replaces the Assignment 2 administration page used to view contact messages.
    
    Route::get('messages', [AdminMessageController::class, 'index'])->name('messages.index'); // Displays the contact messages submitted through the website.
});

// These routes handle the user profile functions and require users to be logged in.

// They are included to support the profile pages provided by Laravel Breeze.

Route::middleware('auth')->group(function () { // Protects all profile routes so only authenticated users can access them.

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // Displays the form for editing the user's profile.
    
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); // Saves changes made to the user's profile.
    
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy'); // Deletes the user's account.
});

require __DIR__ . '/auth.php'; // Loads the authentication routes provided by Laravel Breeze, including login and logout.
