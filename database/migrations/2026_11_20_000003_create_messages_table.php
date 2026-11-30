<?php

// This is the MIGRATION that builds the messages table, which stores what visitors send through Contact the HOD.

// created_at (added by timestamps()) is what lets us list the newest first.

// ASSIGNMENT 2 -> MAJOR PROJECT: this recreates my CREATE TABLE messages from itportal.sql: id, name, email, subject, message TEXT and created_at (A2 used DEFAULT CURRENT_TIMESTAMP, Laravel's timestamps() fills it in).

use Illuminate\Database\Migrations\Migration; // base migration class

use Illuminate\Database\Schema\Blueprint; // column builder

use Illuminate\Support\Facades\Schema; // schema builder

return new class extends Migration //anonymous migration class
{
    public function up(): void // this creates the table
    {
        Schema::create('messages', function (Blueprint $table) { // messages from "Contact the HOD"
           
            $table->id(); //the primary key
            
            $table->string('name', 150); // the sender's name
            
            $table->string('email', 190);// the sender's email
            
            $table->string('subject', 200); // subject line
            
            $table->text('message');  // message body (10-1000 chars checked by the Form Request)
            
            $table->timestamps(); // created_at is used to list newest first
        });
    }

    public function down(): void // undo
    {
        Schema::dropIfExists('messages'); // drop table
    }
};
