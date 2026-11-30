<?php

// This is the MIGRATION that builds the courses table (the same columns and rules as my Assignment 2 itportal.sql).

// A migration is version-controlled SQL written in PHP: 'php artisan migrate' runs up() to create the table and a rollback runs down().

// ASSIGNMENT 2 -> MAJOR PROJECT: this recreates my CREATE TABLE courses from itportal.sql: id (primary key), code CHAR(6) NOT NULL UNIQUE, name VARCHAR(150), credits TINYINT UNSIGNED,

// prerequisites VARCHAR(255), description TEXT and the CHECK that credits are between 1 and 4. (A2 had prerequisites NOT NULL DEFAULT ''; here it is nullable and the page shows "None".)

use Illuminate\Database\Migrations\Migration; // base class for migrations

use Illuminate\Database\Schema\Blueprint; // describes table columns

use Illuminate\Support\Facades\DB;    // lets us run the CHECK constraint SQL

use Illuminate\Support\Facades\Schema;   // schema builder

return new class extends Migration // anonymous migration class
{
    public function up(): void // runs on "php artisan migrate"
    {
        Schema::create('courses', function (Blueprint $table) { // courses table (same as Assignment 2)
           
            $table->id(); // id: auto-increment primary key
            
            $table->char('code', 6)->unique();  // 6-character course code, UNIQUE (as in A2)
            
            $table->string('name', 150);  // course name, required
            
            $table->unsignedTinyInteger('credits');  // credits as a small positive number
            
            $table->string('prerequisites', 255)->nullable(); // optional prerequisites (NULL when none)
            
            $table->text('description'); // course description, required
            
            $table->timestamps();   // created_at / updated_at
        });

        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) { // only on MySQL/MariaDB (XAMPP): SQLite, used by php artisan test, cannot ALTER a table to add a constraint
            DB::statement('ALTER TABLE courses ADD CONSTRAINT chk_course_credits CHECK (credits BETWEEN 1 AND 4)'); // A2 rule: credits 1-4 enforced by MySQL too
        } // end of the MySQL-only check
    }

    public function down(): void // runs on rollback
    {
        Schema::dropIfExists('courses'); // remove table
    }
};
