<?php

namespace App\Livewire\Admin\Permissions;

use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class CreatePermission extends Component
{
    #[Validate('required|string|max:255')]
    public string $name = '';

    public function createPermission(): void
    {
        $this->authorize('create permissions');

        $this->validate();

        Permission::create([
            'name' => $this->name,
        ]);

        // $this->flash('success', __('permissions.permission_created'));
        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();

        $this->redirect(route('admin.permissions.index'), true);

    }

    public function render(): View
    {
        return view('livewire.admin.permissions.create-permission');
    }
}
