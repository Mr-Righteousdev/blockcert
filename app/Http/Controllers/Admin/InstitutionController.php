<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InstitutionApproved;
use App\Mail\InstitutionRejected;
use App\Models\Institution;
use Illuminate\Auth\Passwords\PasswordBrokerManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class InstitutionController extends Controller
{
    public function approve(string $hash): RedirectResponse
    {
        Log::info('Approve called with hash: '.$hash);

        $institution = Institution::where('verification_token', $hash)->first();

        if (! $institution) {
            Log::error('Institution not found for hash: '.$hash);
            session()->flash('error', 'Institution not found.');

            return redirect()->route('admin.institutions.pending');
        }

        Log::info('Found institution: '.$institution->name.', status: '.$institution->status);

        if (! $institution->isPending()) {
            session()->flash('error', 'This institution cannot be approved.');

            return redirect()->route('admin.institutions.pending');
        }

        DB::beginTransaction();

        try {
            Log::info('Starting approval process...');

            $institution->approve();
            Log::info('approve() called successfully');

            $institution->clearVerificationToken();
            Log::info('clearVerificationToken() called successfully');

            $user = $institution->getContactUser();
            Log::info('getContactUser result: ' . ($user ? $user->email : 'null'));

            if ($user) {
                Log::info('Creating password reset token...');
                $token = app(PasswordBrokerManager::class)
                    ->broker('users')
                    ->createToken($user);

                Log::info('Token created, building URL...');
                $passwordResetUrl = url(route('password.reset', [
                    'token' => $token,
                    'email' => $user->email,
                ], false));

                Log::info('Queueing approval email to: ' . $user->email);
                Mail::to($user->email)->queue(new InstitutionApproved($institution, $passwordResetUrl));
                Log::info('Email queued successfully');
            } else {
                Log::warning('No user found for institution, skipping email');
            }

            DB::commit();
            Log::info('DB commit successful');

            session()->flash('status', "Institution '{$institution->name}' has been approved.");

            return redirect()->route('admin.institutions.pending');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Approval failed: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'An error occurred while approving the institution: ' . $e->getMessage());

            return redirect()->route('admin.institutions.pending');
        }
    }

    public function reject(Request $request, string $hash): RedirectResponse
    {
        $request->validate([
            'reason' => ['required', 'string', 'min:10'],
        ]);

        $institution = Institution::where('verification_token', $hash)->firstOrFail();

        if (! $institution->isPending()) {
            session()->flash('error', 'This institution cannot be rejected.');

            return redirect()->route('admin.institutions.pending');
        }

        $institution->reject($request->input('reason'));
        $institution->clearVerificationToken();

        $user = $institution->getContactUser();

        if ($user) {
            Mail::to($user->email)->queue(new InstitutionRejected($institution, $request->input('reason')));
        }

        session()->flash('status', "Institution '{$institution->name}' has been rejected.");

        return redirect()->route('admin.institutions.pending');
    }

    public function delete(Request $request, string $hash): RedirectResponse
    {
        $request->validate([
            'confirmation' => ['required', 'string'],
        ]);

        $institution = Institution::where('verification_token', $hash)->firstOrFail();

        if ($request->input('confirmation') !== $institution->name) {
            session()->flash('error', 'Institution name does not match.');

            return redirect()->route('admin.institutions.details', ['hash' => $hash]);
        }

        $name = $institution->name;

        DB::beginTransaction();

        try {
            $user = $institution->getContactUser();
            if ($user) {
                $user->delete();
            }
            $institution->delete();

            DB::commit();

            session()->flash('status', "Institution '{$name}' has been deleted.");

            return redirect()->route('admin.institutions.pending');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'An error occurred while deleting the institution.');

            return redirect()->route('admin.institutions.details', ['hash' => $hash]);
        }
    }

    public function suspend(string $hash): RedirectResponse
    {
        $institution = Institution::where('verification_token', $hash)->firstOrFail();

        if (! $institution->isApproved()) {
            session()->flash('error', 'Only approved institutions can be suspended.');

            return redirect()->route('admin.institutions.details', ['hash' => $hash]);
        }

        $institution->suspend();

        session()->flash('status', "Institution '{$institution->name}' has been suspended.");

        return redirect()->route('admin.institutions.details', ['hash' => $hash]);
    }

    public function reactivate(string $hash): RedirectResponse
    {
        $institution = Institution::where('verification_token', $hash)->firstOrFail();

        if (! $institution->isSuspended()) {
            session()->flash('error', 'Only suspended institutions can be reactivated.');

            return redirect()->route('admin.institutions.details', ['hash' => $hash]);
        }

        $institution->reactivate();

        session()->flash('status', "Institution '{$institution->name}' has been reactivated.");

        return redirect()->route('admin.institutions.details', ['hash' => $hash]);
    }
}
