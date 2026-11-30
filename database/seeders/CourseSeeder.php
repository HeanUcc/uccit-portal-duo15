<?php

// This SEEDER loads the 10 department courses from my Assignment 2 into the courses table, so a fresh database is never empty.

// ASSIGNMENT 2 -> MAJOR PROJECT: the 10 courses below are copied from the INSERT INTO courses statement in my A2 database/itportal.sql. I did not change any of them.

namespace Database\Seeders; // seeders namespace

use App\Models\Course; // Course model
use Illuminate\Database\Seeder; // base seeder class

class CourseSeeder extends Seeder // loads the 10 courses from itportal.sql (Assignment 2)
{
    public function run(): void // called by DatabaseSeeder
    {
        $courses = [ // [code, name, credits, prerequisites (null = none), description]
           
            ['ITT307', 'Introduction to Information Technology', 3, null, 'Introduces information technology concepts, basic computer systems and functionality, information technology terminologies.'],  // information for ITT307 / Introduction to Information Technology
            
            ['ITT113', 'Computer Applications', 3, 'ITT116 & ITT307', 'Introduces students to basic computer software, applications and digital tools.'],  // information for ITT113 / Computer Applications
            
            ['ITT209', 'Programming Techniques', 3, 'ITT307', 'Develop skills in basic programming tools, learning the fundamentals of programming, basic app development techniques.'],  // information for ITT209 / Programming Techniques
            
            ['ITT304', 'Database Management Systems', 3, 'ITT201', 'Covers data modelling, keys, SQL, and relational database concepts.'],  // information for ITT304 / Database Management Systems
            
            ['ITT116', 'Internet Authoring', 3, 'ITT201', 'Introduces CSS, HTML, client server and web development.'],  // information for ITT116 / Internet Authoring
            
            ['ITT316', 'Computer Essentials', 3, 'ITT307', 'Covers basic hardware, software, operating systems, and computer concepts.'],  // information for ITT316 / Computer Essentials
            
            ['ITT208', 'Data Analysis', 3, 'ITT304', 'Introduces students to the process of collecting, organizing, interpreting, preparing and presenting data.'],  // information for ITT208 / Data Analysis
            
            ['ITT302', 'Cybersecurity', 3, 'ITT303', 'Introduces students to the processes to protecting computer systems, data, network, and security principles,.'],  // information for ITT302 / Cybersecurity
            
            ['ITT107', 'Object-Oriented Programming', 4, 'ITT209', 'Develop student skills to better organize coding by using classes and objects to structure.'],  // information for ITT107 / Object-Oriented Programming
            
            ['ITT303', 'Computer Troubleshooting Fundamentals', 3, 'ITT316', 'Introduces students to the process of identifying, resolving, and diagnosing common computer software and hardware problems.'],  // information for ITT303 / Computer Troubleshooting Fundamentals
        ];

        foreach ($courses as [$code, $name, $credits, $pre, $desc]) { // loop each course
            Course::updateOrCreate( // insert, or update if the code exists (safe to re-run)
                ['code' => $code], // lookup key
               
                ['name' => $name, 'credits' => $credits, 'prerequisites' => $pre, 'description' => $desc] // values
            );
        }
    }
}
