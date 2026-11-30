<?php

// This is the controller for the PUBLIC Faculty/Staff Directory page. It reads every staff member from the database using the Staff model

// and hands them to the directory view. (It replaces my staff.php from Assignment 2.)

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my staff.php from Assignment 2, whose main function was "displaying the staff details" (the staff directory and their photos).

namespace App\Http\Controllers; // controllers namespace

use App\Models\Staff; // Staff model

class StaffDirectoryController extends Controller // public staff directory
{
    public function index() // list every staff member
    {
        // A2: $staffMembers = (new Staff((new Database())->connect()))->all(); - the page never contained SQL, it called the class. Here the Staff model does the same, sorted by name.
        $staff = Staff::orderBy('name')->get(); // read all staff from the DB sorted by name
        return view('directory', compact('staff')); // pass them to the view
    }
}
