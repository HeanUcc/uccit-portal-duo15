{{-- This is the ADMIN course list: a table of all the courses with Edit and Delete buttons and an Add Course button. Delete is a POST form (sent as DELETE)
     with a confirm popup, the same safe-delete idea I used in Assignment 2. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/courses/index.php. Same table, same Edit link and same delete form with the confirm('Are you sure...') popup and a POST (now sent as DELETE with @method). The saved/deleted messages come from the flash 'success' message. --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Manage Courses') {{-- for the browser tab title --}}

@section('content') {{-- start of content --}}

<div class="page-heading split-heading"> <!-- heading with a button on the right -->
    <div><p class="eyebrow">Administration</p><h1>Manage Courses</h1></div> <!-- the label + heading -->
    <a class="button" href="{{ route('admin.courses.create') }}">Add Course</a> <!-- goes to the blank add-course form -->
</div> 

<div class="table-wrap"> <!-- this is a wrapper that lets the table scroll sideways on phones -->

<table> <!-- the courses table -->
    <thead><tr><th>Code</th><th>Name</th><th>Credits</th><th>Action</th></tr></thead> <!-- column headings -->
    <tbody> <!-- table body -->
    {{-- in assignment 2 my admin/courses/index.php looped over the courses and printed one row for each. The controller sends $courses and @forelse does the loop here. --}}
    @forelse ($courses as $course) {{-- loop over the courses; the @empty part below runs if there are none --}}
        <tr> {{-- one row per course --}}
            <td>{{ $course->code }}</td><td>{{ $course->name }}</td><td>{{ $course->credits }}</td> {{-- the course's code, name and credits --}}
            <td class="actions"> {{-- the Edit and Delete buttons --}}
                <a href="{{ route('admin.courses.edit', $course) }}">Edit</a> {{-- link to the edit form for THIS course --}}
                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" onsubmit="return confirm('Delete {{ $course->code }}?');"> {{-- delete form; confirm() shows the "are you sure" popup and cancels if they press Cancel --}}
                    @csrf @method('DELETE') {{-- CSRF token + tell Laravel this POST is really a DELETE --}}
                    
                    <button class="link-button danger-text" type="submit">Delete</button> {{-- the red delete button --}}
                </form> {{-- end of delete form --}}
            </td> 
        </tr> 
    @empty {{-- runs when there are no courses --}}
        <tr><td colspan="4">No courses found.</td></tr> {{-- this displays the message spanning all of the 4 columns --}}
    @endforelse
    
    </tbody> <!-- end of body -->

    </table> <!-- end of table -->

</div> <!-- end of wrapper -->
@endsection {{-- end of content --}}
