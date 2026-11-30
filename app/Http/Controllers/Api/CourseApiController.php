<?php

// This file contains the controller responsible for handling requests to the JSON API.

// It provides a list of courses through the /api/courses URL in JSON format,

// allowing other applications and programs to access the course information.

// This feature was added in the Major Project and was not included in Assignment 2.

// It uses the same Course model as the courses.php page from our Assignment 2,

// but returns the course information as JSON instead of displaying it as an HTML page.

namespace App\Http\Controllers\Api; // Defines the namespace where the API controller is located.

use App\Http\Controllers\Controller; // Imports the main controller class that this API controller extends.

use App\Models\Course;  // Imports the Course model to access course information from the database.

class CourseApiController extends Controller // Creates the controller responsible for handling course API requests.
{
    public function index() // Defines the method that handles requests to GET /api/courses.
    {
        return response()->json(Course::orderBy('code')->get()); // Retrieves all courses, sorts them by course code, and returns the results in JSON format.
    }
}
