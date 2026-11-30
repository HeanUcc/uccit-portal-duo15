<?php

// This SEEDER will load the 5 sample  staff members from my Assignment 2 into the staff table.

// NEW IN THE MAJOR PROJECT: each member also gets a photo with there initials (database/seeders/staff-photos), copied into storage/app/public/staff,

// so the directory shows photos straight after "php artisan migrate --seed".

// ASSIGNMENT 2 -> MAJOR PROJECT: the 5 staff members below are from the INSERT INTO staff statement in our assignment 2 itportal.sql (the photo column was empty there, so the directory showed my "IT Lecturer" placeholder).

// Instead of keeping the placeholder I add photos for all of the sample staff with their initials.

namespace Database\Seeders; // seeders namespace

use App\Models\Staff;   // Staff model
use Illuminate\Database\Seeder;  // base seeder class
use Illuminate\Support\Facades\Storage;  // Laravel file storage (used to copy the avatar photos)

class StaffSeeder extends Seeder // loads the 5 sample staff members from Assignment 2
{
    public function run(): void // called by DatabaseSeeder
    {
        $staff = [ // [name, position, phone, email, photo file in database/seeders/staff-photos]
           
            ['Dr. Dalton Hall', 'Head of Department', '876-525-3051', 'dalton.hall@hod.com', 'dalton-hall.png'],  // the data for Dr. Dalton Hall / Head of Department
            
            ['Mr. Rashford Seymour', 'Senior Lecturer', '876-345-1212', 'rashford.senior@sl.com', 'rashford-seymour.png'],  // the data for Mr. Rashford Seymour / Senior Lecturer
            
            ['Ms. Daviah Mannings', 'Lecturer', '876-648-3333', 'daviah.mannings@cl.com', 'daviah-mannings.png'],  // the data for Ms. Daviah Mannings / Lecturer
            
            ['Mr. Cristiano Messi', 'Systems Administrator', '876-710-1077', 'cristiano.messi@goatssa.com', 'cristiano-messi.png'],  // the data for Mr. Cristiano Messi / Systems Administrator
            
            ['Mrs. Sabrina Bondy', 'Department Administrator', '876-745-4891', 'sabrina.bondy@da.com', 'sabrina-bondy.png'],  // the data for Mrs. Sabrina Bondy / Department Administrator
        ];

        foreach ($staff as [$name, $position, $phone, $email, $photoFile]) { // loop each member
            $source = database_path('seeders/staff-photos/' . $photoFile); // full path of the avatar file inside the project
            $photo = null;     // start with "no photo"
            if (is_file($source)) { // only if the avatar file really exists
                $photo = 'staff/' . $photoFile; // path stored in the DB (relative to the public disk)
                Storage::disk('public')->put($photo, file_get_contents($source)); // copy the avatar into storage/app/public/staff
            } // end of the file check

            Staff::updateOrCreate( // insert or update by email
                ['email' => $email],
                ['name' => $name, 'position' => $position, 'phone' => $phone, 'photo' => $photo] // photo is the stored path (or NULL)
            );
        }
    }
}
