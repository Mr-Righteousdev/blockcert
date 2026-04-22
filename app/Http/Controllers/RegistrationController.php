<?php

namespace App\Http\Controllers;

class RegistrationController extends Controller
{
    public function success()
    {
        return view('auth.registration-success');
    }

    public function verified()
    {
        return view('auth.email-verified');
    }
}
