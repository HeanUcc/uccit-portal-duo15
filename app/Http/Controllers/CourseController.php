<?php

// This is the controller for the PUBLIC course pages: index() lists all the courses and show() displays one course.

// show() uses ROUTE MODEL BINDING: Laravel reads the id from the URL, finds that Course by itself and gives a 404 page if it does not exist

// (this replaces the 'friendly message if the id is missing' check I did in Assignment 2's course.php).

// ASSIGNMENT 2 -> MAJOR PROJECT: this combines my courses.php (the list of courses, each with a link to its details) and my course.php (the details page for one course) from Assignment 2.

namespace App\Http\Controllers; // controllers namespace

use App\Models\Course; //the Course model

class CourseController extends Controller // the public course pages
{
    // A2: courses.php used $courseModel->all() and looped through the courses to show the code, name and credits.
    public function index() // list all courses
    {
        $courses = Course::orderBy('code')->get(); // fetch all courses ordered by code
        return view('courses.index', compact('courses')); // show list
    }

    // A2: course.php read the id with filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT), called find($id) and showed "Course not found" if the id was missing or did not exist.
    
    // Route model binding does all of that now: Laravel finds the Course from the id in the URL (/courses/3) and shows a 404 page when it does not exist.
    public function show(Course $course) // route model binding: Laravel loads the Course from {course} id
    {
        return view('courses.show', compact('course')); // any unknown id automatically gives a 404 page
    }
}
