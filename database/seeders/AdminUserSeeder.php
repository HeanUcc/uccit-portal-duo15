<?php

// This SEEDER creates the admin login (the same email and the same password hash as Assignment 2) in the users table

// (the users table itself comes from the Breeze starter kit).

// ASSIGNMENT 2 -> MAJOR PROJECT: this is the INSERT INTO users statement from my A2 itportal.sql. It is the same administrator (duoadmin@itportal.com) with the SAME password hash I made with password_hash() in A2,

// so my Assignment 2 password still works. Breeze's users table calls the column 'password' instead of my 'password_hash'.

namespace Database\Seeders; // seeders namespace

use Illuminate\Database\Seeder;  // base seeder class

use Illuminate\Support\Facades\DB; // query builder: writes straight to the users table (NEW: avoids the User model's password "hashed" cast)

class AdminUserSeeder extends Seeder // this recreates the Assignment 2 admin account
{
    public function run(): void // called by DatabaseSeeder
    {
        DB::table('users')->updateOrInsert( // update the admin if the email exists, otherwise insert (safe to re-run)
            ['email' => 'duoadmin@itportal.com'], // first array = how to FIND the admin (same email as Assignment 2)
            [  // second array = the values to save
                'name' => 'Portal Administrator', // same name as Assignment 2
                
                // The SAME bcrypt hash created with PHP in Assignment 2. Laravel verifies bcrypt hashes, so our A2 password still works.
                
                // Writing with DB::table (not the User model) means Laravel will not try to re-hash or reject it. Never plain text.
                
                'password' => '$2y$12$OMro.Qd.tQaMV3fxRGecOubG3gS/Tzzl0S.WhZUMhjb.jvtmd0RVW', // the password column: the bcrypt hash made in Assignment 2 using terminal
                
                'email_verified_at' => now(), // mark the email as verified so the starter kit never blocks this login
                
                'remember_token' => null, // no remember-me token yet
                
                'created_at' => now(),//for when the row was created
                
                'updated_at' => now(), // for when the row was last changed
            ]
        ); 
    }
}
