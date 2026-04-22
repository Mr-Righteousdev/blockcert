<?php

namespace App\Livewire\Admin\Institutions;

use App\Models\Institution;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class PendingInstitutions extends Component
{
    public function render(): View
    {
        $pendingInstitutions = Institution::query()
            ->whereIn('status', [
                Institution::STATUS_PENDING_VERIFICATION,
                Institution::STATUS_PENDING,
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $counts = [
            'pending_verification' => Institution::query()->where('status', Institution::STATUS_PENDING_VERIFICATION)->count(),
            'pending' => Institution::query()->where('status', Institution::STATUS_PENDING)->count(),
        ];

        return view('livewire.admin.institutions.pending', [
            'pendingInstitutions' => $pendingInstitutions,
            'counts' => $counts,
        ]);
    }
}
