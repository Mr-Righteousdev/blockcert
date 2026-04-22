<?php

namespace App\Livewire\Admin\Institutions;

use App\Models\Institution;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class InstitutionDetails extends Component
{
    public Institution $institution;

    public string $rejectReason = '';

    public bool $showRejectModal = false;

    public bool $showDeleteModal = false;

    public string $deleteConfirmation = '';

    public function mount(string $hash): void
    {
        $this->institution = Institution::where('verification_token', $hash)->firstOrFail();
    }

    public function render(): View
    {
        $this->institution->refresh();

        return view('livewire.admin.institutions.details');
    }

    public function openRejectModal(): void
    {
        $this->showRejectModal = true;
        $this->rejectReason = '';
    }

    public function closeRejectModal(): void
    {
        $this->showRejectModal = false;
        $this->rejectReason = '';
    }

    public function openDeleteModal(): void
    {
        $this->showDeleteModal = true;
        $this->deleteConfirmation = '';
    }

    public function closeDeleteModal(): void
    {
        $this->showDeleteModal = false;
        $this->deleteConfirmation = '';
    }
}
