<?php

// This is our custom settings file for the portal (the HOD name and email, the UCC application link and the real UCC social media accounts).

// Keeping them here means we change them in ONE place and the whole app updates. We read them with config('portal.key').

// ASSIGNMENT 2 -> MAJOR PROJECT: in A2 my includes/config.php held the settings the whole portal used (DB_HOST, DB_NAME, BASE_URL, UPLOAD_DIR...). Laravel keeps the database settings in .env,

// and this file holds the extra portal settings: the HOD's details (from my A2 staff data), the UCC application link and the UCC social media accounts.

// Custom portal settings. Read anywhere with config('portal.key').
return [  // return the settings as an array of key => value
    
    'hod_name' => 'Dr. Dalton Hall',     // HOD name from the Assignment 2 staff data
    
    'hod_email' => 'dalton.hall@hod.com',  // HOD email: used by the Email FAB (from Assignment 2 data)
    
    'application_url' => 'https://ucc.edu.jm/apply', // UCC "Apply Online" page (linked from ucc.edu.jm)
    
    'ucc_url' => 'https://ucc.edu.jm/',  //for the UCC main website (used on the admissions page)
    
    'requirements_url' => 'https://www.ucc.edu.jm/programmes/undergraduate/requirements', // UCC undergraduate admission requirements page (linked from the admissions page)
    
    'facebook_url' => 'https://www.facebook.com/uccjamaica', // For the UCC official Facebook page
    
    'x_url' => 'https://x.com/uccjamaica',   //For the UCC official X (Twitter) account
    
    'instagram_handle' => 'uccjamaica', // For the UCC official Instagram handle (no @)
];  // end of the settings array
