<?php

// This controller handles the login form POST. I let the Breeze starter kit do the real login (check the email and password, regenerate the session),

// and then I add my Assignment 2 "Remember my email" cookie feature on top: the email (NEVER the password) is saved in a cookie for 30 days when the box is ticked,

// and the cookie is removed when it is unticked. (In A2, admin/login.php used setcookie('remember_email', ...) for this.)

// ASSIGNMENT 2 -> MAJOR PROJECT: in admin/login.php I did setcookie('remember_email', $email, [...30 days...]) when the box was ticked and expired it when it was not. Same idea here with Laravel's Cookie class.

namespace App\Http\Controllers\Auth; // auth controllers namespace (same place as the Breeze controllers)

use App\Http\Controllers\Controller;         // base controller

use App\Http\Controllers\Auth\AuthenticatedSessionController; // Breeze's own login controller

use App\Http\Requests\Auth\LoginRequest;    // Breeze's login Form Request (validates and checks the password)

use Illuminate\Http\RedirectResponse;   // the type of answer we return

use Illuminate\Support\Facades\Cookie;   // lets us create and remove cookies

class RememberEmailLoginController extends Controller // login + remember-my-email cookie
{
    public function store(LoginRequest $request): RedirectResponse // POST /login
    {
        $response = app(AuthenticatedSessionController::class)->store($request); // Breeze verifies the hashed password and regenerates the session (A2: password_verify + session_regenerate_id); a wrong login throws here and shows the general error

        if ($request->boolean('remember_email')) { // the "Remember my email for 30 days" box was ticked
            Cookie::queue('remember_email', (string) $request->input('email'), 60 * 24 * 30); // save ONLY the email for 30 days (minutes: 60 x 24 x 30); Laravel encrypts it
        } else { // the box was not ticked
            Cookie::queue(Cookie::forget('remember_email')); // remove the cookie, like A2 did when the box was unticked
        } // end of the cookie check

        return $response; // continue to the dashboard
    }
}
