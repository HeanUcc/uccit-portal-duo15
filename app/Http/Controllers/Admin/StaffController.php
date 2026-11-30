<?php

// This is the admin controller for the staff: it lists them, adds a new member (with the photo upload) and deletes a member.
// The photos are stored with Laravel's Storage on the 'public' disk, and deleting a member ALSO deletes their photo file.

// ASSIGNMENT 2 -> MAJOR PROJECT: this replaces my admin/staff folder from Assignment 2: index.php (list), add.php (add with the photo upload) and delete.php (delete the member AND the photo file).
// In A2 I checked the upload error code, the size and the real MIME type by hand and moved the file to uploads/staff with a random name. Laravel's file validation (StaffRequest) and Storage do that now.

namespace App\Http\Controllers\Admin; // admin controllers namespace

use App\Http\Controllers\Controller;      // base controller
use App\Http\Requests\StaffRequest;     // validation incl. photo rules
use App\Models\Staff;                // Staff model
use Illuminate\Support\Facades\Storage;    // Laravel file storage

class StaffController extends Controller // add and delete staff
{
    // A2: admin/staff/index.php (the Manage Staff table with a Delete button).
    public function index() // GET admin/staff
    {
        $staff = Staff::orderBy('name')->get(); // all staff
        return view('admin.staff.index', compact('staff')); // list with delete buttons
    }

    // A2: the form part of admin/staff/add.php.
    public function create() // GET admin/staff/create
    {
        return view('admin.staff.create'); // add-staff form
    }

    // A2: admin/staff/add.php after the POST. StaffRequest holds the same rules (name pattern, position max 120, phone 7 to 15 digits, email max 190, photo required, JPG/PNG, max 2 MB).
    public function store(StaffRequest $request) // POST admin/staff
    {
        $data = $request->validated(); // validated text fields + photo
        if ($request->hasFile('photo')) { // a photo is optional
            // A2: bin2hex(random_bytes(16)) . '.jpg/png' then move_uploaded_file() into UPLOAD_DIR. store() already gives the file a unique random name and moves it into storage/app/public/staff.
            $data['photo'] = $request->file('photo')->store('staff', 'public'); // save to storage/app/public/staff with a unique generated name
        }
        Staff::create($data); // insert row with the stored photo path
        return redirect()->route('admin.staff.index')->with('success', 'Staff member added.'); // back to list
    }

    // A2: admin/staff/delete.php. It deleted the row and then unlink()ed the photo file; the same two steps happen below.
    public function destroy(Staff $staff) // DELETE admin/staff/{staff}
    {
        if ($staff->photo) { // only if a photo is recorded
            // A2: unlink(UPLOAD_DIR . $photo) with a check that the file exists. delete() on the public disk does the same safely.
            Storage::disk('public')->delete($staff->photo); // delete the photo file too
        }
        $staff->delete(); // delete the DB row
        return redirect()->route('admin.staff.index')->with('success', 'Staff member and photo deleted.'); // confirm
    }
}
