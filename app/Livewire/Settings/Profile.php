<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Profile extends Component
{
    use WithFileUploads;

    public User $user;

    public $name;

    public $email;

    public $profile_photo; // Add this for the upload

    public $temp_profile_photo; // Add this for preview

    /**
     * Mount the component with user data
     */
    public function mount(): void
    {
        $this->user = Auth::user();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
    }

    /**
     * Validation rules
     */
    protected function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user->id),
            ],
            'profile_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'], // Add this
        ];
    }

    /**
     * Real-time validation
     */
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);

        // Generate preview when photo is uploaded
        if ($propertyName === 'profile_photo') {
            $this->temp_profile_photo = $this->profile_photo->temporaryUrl();
        }
    }

    /**
     * Update user profile
     */
    public function updateProfile()
    {
        $validated = $this->validate();

        $this->user->fill([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        if ($this->user->isDirty('email')) {
            $this->user->email_verified_at = null;
        }

        $this->user->save();

        // Handle profile photo upload
        if ($this->profile_photo) {
            $this->user->clearMediaCollection('profile_photo');
            $this->user->addMedia($this->profile_photo->getRealPath())
                ->toMediaCollection('profile_photo');

            // Clear the temporary upload
            $this->profile_photo = null;
            $this->temp_profile_photo = null;
        }

        session()->flash('status', 'Profile updated successfully');

        $this->dispatch('profile-updated');
    }

    /**
     * Remove profile photo
     */
    public function removeProfilePhoto()
    {
        $this->user->clearMediaCollection('profile_photo');
        $this->temp_profile_photo = null;
        $this->profile_photo = null;

        session()->flash('status', 'Profile photo removed successfully');
    }

    /**
     * Delete user account
     */
    public function deleteAccount()
    {
        $user = $this->user;

        Auth::logout();

        $user->delete();

        session()->invalidate();
        session()->regenerateToken();

        return redirect()->route('home');
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.settings.profile');
    }
}
