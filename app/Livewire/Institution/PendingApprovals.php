<?php

namespace App\Livewire\Institution;

use App\Models\CertificateBatch;
use App\Services\CertificateService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class PendingApprovals extends Component
{
    public function render()
    {
        $user = Auth::user();

        $batches = CertificateBatch::query()
            ->where('institution_id', $user->institution_id)
            ->where('signature_required', true)
            ->where('status', CertificateBatch::STATUS_PENDING_REVIEW)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('livewire.institution.pending-approvals', [
            'batches' => $batches,
        ]);
    }

    public function approve(int $batchId)
    {
        $user = Auth::user();
        $batch = CertificateBatch::findOrFail($batchId);

        if ($batch->institution_id !== $user->institution_id) {
            session()->flash('error', 'You do not have permission to approve this batch.');

            return;
        }

        if ($batch->hasSignatureFrom($user)) {
            session()->flash('error', 'You have already approved this batch.');

            return;
        }

        $service = app(CertificateService::class);
        $service->addSignatureToBatch($batch, $user);

        session()->flash('status', 'Batch approved successfully!');

        if ($batch->fresh()->hasQuorum()) {
            session()->flash('status', 'Batch approved! Quorum reached - certificates have been issued.');
        }
    }
}
