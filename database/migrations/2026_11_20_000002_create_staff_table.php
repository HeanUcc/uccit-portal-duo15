<?php

// This is the MIGRATION that builds the staff table (the same columns as Assignment 2). The photo column is nullable because a member may have no photo.

// ASSIGNMENT 2 -> MAJOR PROJECT: this recreates my CREATE TABLE staff from itportal.sql: id, name VARCHAR(150), position VARCHAR(120), phone VARCHAR(30), email VARCHAR(190) and photo (the stored file name/path).

use Illuminate\Database\Migrations\Migration; // base migration class

use Illuminate\Database\Schema\Blueprint; // column builder
use Illuminate\Support\Facades\Schema; // schema builder

return new class extends Migration // anonymous migration class
{
    public function up(): void // create the table
    {
        Schema::create('staff', function (Blueprint $table) { // staff table (same columns as Assignment 2)
            
            $table->id();     // primary key
            
            $table->string('name', 150);   // staff member's name
            
            $table->string('position', 120);  // position, e.g. Lecturer
            
            $table->string('phone', 30);  // phone number (tel: link)
            
            $table->string('email', 190);  //the email address (mailto: link)
            
            $table->string('photo')->nullable(); //the stored photo path, NULL when no photo
            
            $table->timestamps();                  // created_at / updated_at
        });
    }

    public function down(): void // undo
    {
        Schema::dropIfExists('staff'); // drop table
    }
};
