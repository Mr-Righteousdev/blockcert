<?php

namespace App\Livewire\Settings;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Component;

class Password extends Component
{
    public User $user;

    public $current_password = '';

    public $password = '';

    public $password_confirmation = '';

    /**
     * Mount the component with user data
     */
    public function mount(): void
    {
        $this->user = Auth::user();
    }

    /**
     * Validation rules
     */
    protected function rules()
    {
        return [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Rules\Password::defaults(), 'confirmed'],
        ];
    }

    /**
     * Real-time validation messages
     */
    protected function messages()
    {
        return [
            'current_password.current_password' => 'The current password is incorrect.',
        ];
    }

    /**
     * Real-time validation
     */
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    /**
     * Update user password
     */
    public function updatePassword()
    {
        $validated = $this->validate();

        $this->user->update([
            'password' => Hash::make($validated['password']),
        ]);

        // Clear the form
        $this->reset(['current_password', 'password', 'password_confirmation']);

        session()->flash('status', 'Password updated successfully');

        $this->dispatch('password-updated');
    }

    /**
     * Render the component
     */
    public function render()
    {
        return view('livewire.settings.password');
    }
}
