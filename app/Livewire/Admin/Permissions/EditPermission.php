<?php

namespace App\Livewire\Admin\Permissions;

use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Spatie\Permission\Models\Permission;

class EditPermission extends Component
{
    public Permission $permission;

    #[Validate('required|string|max:255')]
    public string $name = '';

    public function mount(Permission $permission): void
    {
        $this->authorize('update permissions');

        $this->permission = $permission;
        $this->name = $permission->name;
    }

    public function savePermission(): void
    {
        $this->authorize('update permissions');

        $this->validate();

        $this->permission->update([
            'name' => $this->name,
        ]);

        Notification::make()
            ->title('Saved successfully')
            ->success()
            ->send();
        $this->redirect(route('admin.permissions.index'), true);

    }

    public function render(): View
    {
        return view('livewire.admin.permissions.edit-permission');
    }
}
