<?php

// This is the admin controller that lists every message sent through the Contact the HOD form, with the NEWEST messages first.

// ASSIGNMENT 2 -> MAJOR PROJECT: this is my admin/messages/index.php from Assignment 2, the administrator's Contact the HOD inbox that showed the messages from newest to oldest.

namespace App\Http\Controllers\Admin; // admin controllers namespace

use App\Http\Controllers\Controller; // base controller
use App\Models\Message;              // Message model

class MessageController extends Controller // list contact messages
{
    public function index() // GET admin/messages
    {
        // A2: (new Message(...))->all() with ORDER BY created_at DESC, id DESC.
        $messages = Message::latest()->get(); // newest first (orders by created_at DESC)
        return view('admin.messages.index', compact('messages')); // show them
    }
}
