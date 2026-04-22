<?php

namespace App\Livewire\Institution;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public int $totalCertificates = 0;

    public int $totalBatches = 0;

    public int $pendingApprovals = 0;

    public int $issuedThisMonth = 0;

    public function mount(): void
    {
        $user = Auth::user();
        $institution = $user->institution;

        if (! $institution) {
            return;
        }

        $this->totalCertificates = Certificate::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->count();

        $this->totalBatches = CertificateBatch::where('institution_id', $institution->id)
            ->count();

        $this->pendingApprovals = CertificateBatch::where('institution_id', $institution->id)
            ->where('status', CertificateBatch::STATUS_PENDING_REVIEW)
            ->count();

        $this->issuedThisMonth = Certificate::where('institution_id', $institution->id)
            ->where('status', 'active')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
    }

    public function render(): View
    {
        return view('livewire.institution.dashboard');
    }
}
