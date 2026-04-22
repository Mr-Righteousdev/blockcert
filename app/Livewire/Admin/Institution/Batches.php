<?php

namespace App\Livewire\Admin\Institution;

use App\Models\CertificateBatch;
use App\Models\Institution;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class Batches extends Component
{
    public Institution $institution;

    public function mount(string $hash): void
    {
        $this->institution = Institution::where('verification_token', $hash)->firstOrFail();
    }

    public function render(): View
    {
        $batches = CertificateBatch::query()
            ->where('institution_id', $this->institution->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.admin.institution.batches', [
            'batches' => $batches,
        ]);
    }
}
