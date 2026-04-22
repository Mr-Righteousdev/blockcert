<?php

namespace App\Http\Controllers;

use App\Mail\InstitutionApplicationReceived;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class InstitutionVerificationController extends Controller
{
    public function verify(string $token): RedirectResponse
    {
        $institution = Institution::where('verification_token', $token)->first();

        if (! $institution) {
            return redirect()->route('home')
                ->with('error', 'Invalid verification link.');
        }

        if (! $institution->isPendingVerification()) {
            return redirect()->route('home')
                ->with('error', 'This verification link has already been used.');
        }

        $institution->markAsVerified();

        $superAdmins = $institution->users()->where('role', 'super_admin')->get();

        if ($superAdmins->isEmpty()) {
            $superAdmins = User::where('role', 'super_admin')->get();
        }

        foreach ($superAdmins as $admin) {
            Mail::to($admin->email)->queue(new InstitutionApplicationReceived($institution));
        }

        return redirect()->route('email.verified');
    }
}
