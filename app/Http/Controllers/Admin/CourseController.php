<?php

// This is our admin resource controller for the courses. A resource controller has the 7 standard actions and we use 6 of them:
// index (list), create (show the blank form), store (save the new course), edit (show the filled form), update (save the changes) and destroy (delete).
// Only logged-in users can reach it, because the routes are inside the auth middleware group in routes/web.php.

// ASSIGNMENT 2 -> MAJOR PROJECT: this one controller replaces my admin/courses folder from Assignment 2: index.php (list), add.php, edit.php, form.php (the shared form) and delete.php.
// A resource controller is Laravel's standard way of doing add, edit, update and delete, so the five A2 files became these six methods.

namespace App\Http\Controllers\Admin; // admin controllers namespace

use App\Http\Controllers\Controller;  // base controller
use App\Http\Requests\CourseRequest;   // validation for create/update
use App\Models\Course;    // Course model

class CourseController extends Controller // resource controller: index/create/store/edit/update/destroy
{
    // Asignment 2: admin/courses/index.php (the Manage Courses table with Edit and Delete buttons).
    public function index() // GET admin/courses
    {
        $courses = Course::orderBy('code')->get(); // load all courses
        return view('admin.courses.index', compact('courses')); // admin course list
    }

    // A2: admin/courses/add.php showing the empty form (it used form.php, the shared form).
    public function create() // GET admin/courses/create
    {
        return view('admin.courses.create'); // blank form
    }

    // A2: admin/courses/add.php after the POST: verify_csrf(), validate_course(), then $model->create(). CourseRequest does the checking and Laravel adds the CSRF token check by itself.
    public function store(CourseRequest $request) // POST admin/courses
    {
        Course::create($request->validated()); // insert validated data
        return redirect()->route('admin.courses.index')->with('success', 'Course created.'); // back to list
    }

    // A2: admin/courses/edit.php showing the form already filled in (the id came from ?id=). Route model binding finds the course for me now.
    public function edit(Course $course) // GET admin/courses/{course}/edit (route model binding)
    {
        return view('admin.courses.edit', compact('course')); // form filled with the course
    }

    // A2: admin/courses/edit.php after the POST: validate_course($data, $db, $id) and then $model->update(). The 'ignore' in CourseRequest is my old $excludeId.
    public function update(CourseRequest $request, Course $course) // PUT admin/courses/{course}
    {
        $course->update($request->validated()); // update row with validated data
        return redirect()->route('admin.courses.index')->with('success', 'Course updated.'); // back to list
    }

    // A2: admin/courses/delete.php. It already had to be a POST with a CSRF token and a confirm popup; this is a DELETE sent from a POST form, so a plain link cannot delete a course.
    public function destroy(Course $course) // DELETE admin/courses/{course}
    {
        $course->delete(); // remove the row
        return redirect()->route('admin.courses.index')->with('success', 'Course deleted.'); // back to list
    }
}
