<?php

// This is the Eloquent MODEL (the M in MVC) for the courses table. Each Course object is one row. Eloquent is Laravel's ORM:
// it lets us read and save rows with PHP (Course::all(), Course::create()) instead of writing SQL like I did in my Assignment 2 Course class.

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my classes/Course.php from Assignment 2. In Assignment 2 I wrote that the Course class "manages course information in the database and allows the system to
// display, search for, add, edit, and delete course records". In Laravel the Course MODEL does the same job: Eloquent already gives me Course::all(), find(), create(), update() and delete(),
// so I do not have to write the SQL and the five methods by hand anymore. Eloquent still uses prepared statements underneath, so it is as safe as my PDO code was.

namespace App\Models; // models live in App\Models

use Illuminate\Database\Eloquent\Model; // Eloquent base class (the ORM)

class Course extends Model // represents one row of the courses table
{
    // In Assignment 2 I kept the PDO connection in a private property (private PDO $db) and saved it in the constructor. I do not need that now because Eloquent connects by itself
    // using the DB_ settings in the .env file (Assignment 2 kept DB_HOST, DB_NAME, DB_USER and DB_PASS in includes/config.php and used my Database class to connect).
    // $fillable below plays the role of the column list I wrote in my INSERT statement (code, name, credits, prerequisites, description).
    protected $fillable = [ // columns allowed for mass assignment (create/update with arrays)
        'code',          // course code
        'name',          // course name
        'credits',       // credit hours
        'prerequisites', // optional prerequisites text
        'description',   // description text
    ];  // end of the fillable list
}
