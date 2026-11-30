<?php

// This file contains the login and logout routes provided by the Laravel Breeze starter kit.

// The registration routes have been removed because new users should not be able to

// register themselves and gain access to the administration section.

// Only the administrator account created through the database seeder can access the admin area.

// The rest of the authentication routes follow the standard Laravel Breeze setup.

// In our Assignment 2, login and logout were handled using separate PHP files.
// In the Major Project, Laravel manages these actions through its authentication controllers.
// Laravel also handles session termination and cookie management when a user logs out.

use App\Http\Controllers\Auth\AuthenticatedSessionController;  // This will import the controller responsible for displaying the login form and handling login and logout.

use App\Http\Controllers\Auth\ConfirmablePasswordController;  // This will import the controller that asks users to confirm their password before performing sensitive actions.

use App\Http\Controllers\Auth\EmailVerificationNotificationController; // This will import the controller that sends another email verification message.

use App\Http\Controllers\Auth\EmailVerificationPromptController;   // This will import the controller that displays the email verification reminder page.

use App\Http\Controllers\Auth\NewPasswordController;     // This will import the controller that handles saving a new password after a password reset.

use App\Http\Controllers\Auth\PasswordController;    // This will import the controller that allows users to change their current password.

use App\Http\Controllers\Auth\PasswordResetLinkController;// This will import the controller that sends password reset links to users.

use App\Http\Controllers\Auth\VerifyEmailController; // This will import the controller that verifies a user's email address.

use App\Http\Controllers\Auth\RememberEmailLoginController;  // This will import the custom controller that handles login and the remember-email cookie.
use Illuminate\Support\Facades\Route;    // This will import Laravel's Route class to define the authentication URLs.

Route::middleware('guest')->group(function () { // Groups routes that are only accessible to visitors who are not logged in.
    // The registration routes normally provided by Laravel Breeze have been removed
   
    // to prevent visitors from creating their own accounts.

    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');// Displays the login form when a visitor opens the login page.
    
    Route::post('login', [RememberEmailLoginController::class, 'store']);   // Processes the login details and handles the remember-email cookie.
    
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');  // Displays the form for requesting a password reset.
    
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');  // Processes the request and sends a password reset link to the user's email address.
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');   // Displays the form for entering a new password using the reset token.
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');         // Processes and saves the user's new password.
});     // Ends the group of routes available to visitors who are not logged in.

Route::middleware('auth')->group(function () { // Groups routes that can only be accessed by users who are logged in.
    
    Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice'); // Displays a reminder asking the user to verify their email address.
   
    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class) // Handles the email verification link sent to the user's inbox.
        ->middleware(['signed', 'throttle:6,1'])->name('verification.verify');  // Checks that the link is valid and limits requests to six attempts per minute.
    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store']) // Processes a request to send another email verification message.
        ->middleware('throttle:6,1')->name('verification.send');     // Limits requests to six attempts per minute to prevent excessive email requests.
    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm'); // Displays the form asking the user to confirm their password.
    
    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);  // Checks the password entered by the user.
   
    Route::put('password', [PasswordController::class, 'update'])->name('password.update'); // Updates the user's password with the new password provided.
   
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');  // Logs the user out and ends their authenticated session using a POST request.
}); // Ends the group of routes that require the user to be logged in.
