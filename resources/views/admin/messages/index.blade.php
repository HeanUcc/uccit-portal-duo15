{{-- This is the ADMIN page that lists all the messages sent through Contact the HOD, newest first. --}}

{{-- ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/messages/index.php ("Messages are displayed from newest to oldest", each message with the subject, date, sender and the text). --}}

@extends('layouts.portal') {{-- for the layout --}}

@section('title', 'Messages') {{--for the browser tab title --}}

@section('content') {{-- the start of the content --}}
<section class="page-heading"><p class="eyebrow">Administration</p><h1>Messages to the HOD</h1><p>Newest first.</p></section> <!-- for the page heading -->

{{-- in Assignment 2 the admin/messages/index.php also showed the messages from newest to oldest. The controller does the sorting here. --}}
@forelse ($messages as $m) {{-- loop over the messages (already sorted newest first by the controller); @empty runs if none --}}
    
    <article class="card message-card"> {{-- one card per message --}}
        <h2>{{ $m->subject }}</h2> {{-- the subject --}}
        <p class="muted">{{ $m->name }} ({{ $m->email }}) · {{ $m->created_at->format('d M Y, H:i') }}</p> {{-- for who sent it and when; format() shapes the date --}}
        <p>{{ $m->message }}</p> {{-- for the message text (escaped) --}}
    
    </article> {{-- end of card --}}

@empty {{-- no messages yet --}}

    <div class="notice">No messages yet.</div> {{-- friendly message --}}

@endforelse {{-- end of loop --}}
@endsection {{-- end of content --}}
