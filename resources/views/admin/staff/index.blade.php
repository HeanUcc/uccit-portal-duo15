{{-- This is the ADMIN staff list: a table of the staff members with a Delete button for each (deleting also removes their photo file) and an Add Staff Member button. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/staff/index.php: the Manage Staff table with a Delete form and the "Delete this staff member and their photo?" confirm popup. --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Manage Staff') {{-- for the browser tab title --}}

@section('content') {{-- start of content --}}

<div class="page-heading split-heading"> <!-- heading with a button on the right -->
    <div><p class="eyebrow">Administration</p><h1>Manage Staff</h1></div> <!-- label + heading -->
    <a class="button" href="{{ route('admin.staff.create') }}">Add Staff Member</a> <!-- goes to the add-staff form -->
</div> <!-- end of heading -->

<div class="table-wrap"> <!-- lets the table scroll sideways on phones -->

<table> <!-- the staff table -->
    <thead><tr><th>Name</th><th>Position</th><th>Email</th><th>Action</th></tr></thead> <!-- column headings -->
    <tbody> <!-- table body -->
    
    {{-- A2: my admin/staff/index.php listed the staff in this same kind of table. The controller sends $staff and @forelse does the loop here. --}}
    
    @forelse ($staff as $person) {{-- loop over staff; @empty runs if there are none --}}
        <tr> {{-- one row per staff member --}}
            <td>{{ $person->name }}</td><td>{{ $person->position }}</td><td>{{ $person->email }}</td> {{-- name, position and email (escaped) --}}
            <td> {{-- actions cell --}}
                <form method="POST" action="{{ route('admin.staff.destroy', $person) }}" onsubmit="return confirm('Delete this staff member and their photo?');"> {{-- this is for the delete form with a confirm popup --}}
                    @csrf @method('DELETE') {{-- the security token + DELETE verb --}}
                    <button class="link-button danger-text" type="submit">Delete</button> {{-- the red delete button --}}
                </form> {{-- end of delete form --}}
            </td> {{-- end of actions cell --}}
        </tr> {{-- end of row --}}
    
    @empty {{-- no staff in the database --}}
        <tr><td colspan="4">No staff records found.</td></tr> {{-- this will displaythe message across all 4 columns --}}
    
    @endforelse 
    
    </tbody> 

</table>

</div> <!-- end of wrapper for the page size -->
@endsection {{-- end of content --}}
