<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Livewire\Attributes\Session;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class Users extends Component implements HasActions, HasForms
{
    use InteractsWithActions;
    use InteractsWithForms;
    use WithPagination;

    /** @var array<string,string> */
    protected $listeners = [
        'userDeleted' => '$refresh',
    ];

    #[Session]
    public int $perPage = 10;

    /** @var array<int,string> */
    public array $searchableFields = ['name', 'email'];

    #[Url]
    public string $search = '';

    public ?string $role = null;

    public function mount(): void
    {
        $this->authorize('view users');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Action: Delete student (soft delete)
     */
    public function deleteUserAction(): Action
    {
        return Action::make('deleteUser')
            ->label('Delete')
            ->icon('heroicon-o-trash')
            ->color('danger')
            ->model(User::class, true)
            ->requiresConfirmation()
            ->modalHeading('Delete Student')
            ->modalDescription('Are you sure you want to delete this student? This action can be undone by an administrator.')
            ->modalIcon('heroicon-o-exclamation-triangle')
            ->action(function (array $arguments): void {
                $user = User::findOrFail($arguments['userId']);
                $user->delete();

                Notification::make()
                    ->title('user Deleted')
                    ->body('The record has been soft-deleted and can be restored.')
                    ->warning()
                    ->send();
            });
    }

    public function render()
    {
        return view('livewire.admin.users', [
            'users' => User::query()
                ->with('roles')
                ->when($this->search, function ($query, $search): void {
                    $query->whereAny($this->searchableFields, 'LIKE', "%$search%");
                })
                ->when($this->role, fn ($query) => $query->role($this->role))
                ->paginate($this->perPage),
            'roles' => Role::all(),
        ]);
    }
}
