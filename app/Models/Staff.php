<?php

// This is the Eloquent MODEL for the staff table (one Staff object = one staff row). It also has photo_url, a small helper that builds the web address of a staff member's photo,
// or returns null when they have no photo, so the view can show the placeholder.

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my classes/Staff.php from Assignment 2, which managed the staff members in the database (all, create, find and delete).
// The Staff MODEL replaces it: Staff::orderBy('name')->get() is my old all() (ORDER BY name), Staff::create() is create(), Staff::find() is find() and $staff->delete() is delete().

namespace App\Models; // models namespace

use Illuminate\Database\Eloquent\Casts\Attribute; // computed attributes
use Illuminate\Database\Eloquent\Model;           // Eloquent base class

class Staff extends Model // one row of the staff table
{
    protected $table = 'staff'; // explicit table name ("staff" is already plural)

    // $fillable is the same column list as my A2 INSERT INTO staff (name, position, phone, email, photo).
    protected $fillable = ['name', 'position', 'phone', 'email', 'photo']; // mass-assignable columns

    // In Assignment 2 the page checked is_file(UPLOAD_DIR . basename($person['photo'])) and built the address with url('uploads/staff/...').
    // Now the photos live in storage/app/public/staff (Laravel Storage, public disk), and this helper builds the address for me through the storage link.
    // $staff->photo_url gives the image URL, or null when the member has no photo (the view then shows a placeholder)
    protected function photoUrl(): Attribute  // the function name photoUrl becomes the attribute $staff->photo_url
    {
        return Attribute::get(fn () => $this->photo ? asset('storage/' . $this->photo) : null); // needs "php artisan storage:link"
    }
}
