<?php

namespace App\Livewire\Public;

use App\Mail\InstitutionApplicationReceived;
use App\Mail\InstitutionVerification;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.auth')]
class InstitutionRegister extends Component
{
    public string $name = '';

    public string $email = '';

    public string $country = '';

    public string $contact_name = '';

    public string $contact_email = '';

    public string $contact_phone = '';

    public string $website = '';

    public string $address = '';

    public string $registration_number = '';

    public bool $terms_accepted = false;

    public bool $isSubmitting = false;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:institutions,email'],
            'country' => ['required', 'string', 'max:255'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'contact_phone' => ['required', 'string', 'max:50'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'terms_accepted' => ['accepted'],
        ];
    }

    protected function messages(): array
    {
        return [
            'email.unique' => 'An institution with this email already exists.',
            'contact_email.unique' => 'A user with this email already exists.',
        ];
    }

    public function render()
    {
        return view('livewire.public.institution-register');
    }

    public function submit()
    {
        $this->isSubmitting = true;

        $this->validate();

        DB::beginTransaction();

        try {
            $verificationToken = Str::random(16);

            $institution = Institution::create([
                'name' => $this->name,
                'email' => $this->email,
                'country' => $this->country,
                'contact_name' => $this->contact_name,
                'contact_email' => $this->contact_email,
                'contact_phone' => $this->contact_phone,
                'website' => $this->website,
                'address' => $this->address,
                'registration_number' => $this->registration_number,
                'verification_token' => $verificationToken,
                'status' => Institution::STATUS_PENDING_VERIFICATION,
            ]);

            $user = User::create([
                'name' => $this->contact_name,
                'email' => $this->contact_email,
                'password' => Hash::make(Str::random(32)),
                'institution_id' => $institution->id,
                'role' => 'institution_admin',
                'email_verified_at' => now(),
            ]);

            DB::commit();

            $verificationUrl = route('institution.verify', ['token' => $verificationToken]);

            Mail::to($this->contact_email)->queue(new InstitutionVerification($institution, $verificationUrl));

            $superAdmins = User::where('role', 'super_admin')->get();
            foreach ($superAdmins as $admin) {
                Mail::to($admin->email)->queue(new InstitutionApplicationReceived($institution));
            }

            return redirect()->route('registration.success');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->addError('general', 'An error occurred. Please try again.' . $e);
            $this->isSubmitting = false;
        }
    }
}
