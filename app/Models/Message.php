<?php

// This is the Eloquent MODEL for the messages table (one Message object = one message sent to the HOD).

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my classes/Message.php from Assignment 2, which saved the messages sent through Contact the HOD (create) and listed them for the administrator, newest first (all).
// In Laravel Message::create() saves a message and Message::latest()->get() lists them from newest to oldest (my A2 SQL was ORDER BY created_at DESC, id DESC).

namespace App\Models; // models namespace

use Illuminate\Database\Eloquent\Model; // Eloquent base class

class Message extends Model // represents one message sent through the contact form
{
    // $fillable is the same four fields my A2 create() saved: name, email, subject and message. created_at is filled in automatically by Laravel (A2 used DEFAULT CURRENT_TIMESTAMP).
    protected $fillable = ['name', 'email', 'subject', 'message']; // columns filled from the form
}
