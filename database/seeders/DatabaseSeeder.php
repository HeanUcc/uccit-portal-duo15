<?php

// This is the MAIN seeder. 'php artisan migrate --seed' runs this file, which calls the other seeders in order:

// the admin user, then the courses, then the staff. This is why one command builds a complete working database.

// ASSIGNMENT 2 -> MAJOR PROJECT: in Assignment 2 I ran my database/itportal.sql file in phpMyAdmin to create the tables AND insert the sample data.

// In Laravel the migrations create the tables and these seeders insert the same data, so ONE command (php artisan migrate --seed) rebuilds everything.

namespace Database\Seeders; // seeders namespace

use Illuminate\Database\Seeder; // base seeder class

class DatabaseSeeder extends Seeder // main seeder run by "migrate --seed"
{
    public function run(): void // runs the other seeders in order
    {
        $this->call([ // call each seeder class
            AdminUserSeeder::class,// 1 admin user
            CourseSeeder::class, // 10 sample courses
            StaffSeeder::class,  // 5 sample staff
        ]);
    }
}
