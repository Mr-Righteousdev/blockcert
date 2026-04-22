<?php

namespace App\Livewire\Admin\Institution;

use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Institution;
use App\Services\CertificateService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Livewire\Component;

class BatchDetails extends Component
{
    public CertificateBatch $batch;

    public Institution $institution;

    public function mount(string $hash, int $id): void
    {
        $this->institution = Institution::where('verification_token', $hash)->firstOrFail();
        $this->batch = CertificateBatch::where('id', $id)
            ->where('institution_id', $this->institution->id)
            ->firstOrFail();
    }

    public function render(): View
    {
        $this->batch->load('certificates');

        return view('livewire.admin.institution.batch-details', [
            'batch' => $this->batch,
        ]);
    }

    public function approveBatch(): RedirectResponse
    {
        $service = app(CertificateService::class);
        $service->approveBatch($this->batch);

        session()->flash('status', 'Batch approved successfully.');

        return redirect()->route('admin.institution.batches', ['hash' => $this->institution->details_hash]);
    }

    public function rejectBatch(): RedirectResponse
    {
        $service = app(CertificateService::class);
        $service->rejectBatch($this->batch);

        session()->flash('status', 'Batch rejected.');

        return redirect()->route('admin.institution.batches', ['hash' => $this->institution->details_hash]);
    }

    public function removeStudent(int $certificateId): void
    {
        $certificate = Certificate::find($certificateId);
        if ($certificate && $certificate->batch_id === $this->batch->id) {
            $service = app(CertificateService::class);
            $service->removeStudentFromBatch($certificate);
            $this->batch->refresh();
        }
    }

    public function flagStudent(int $certificateId): void
    {
        $certificate = Certificate::find($certificateId);
        if ($certificate && $certificate->batch_id === $this->batch->id) {
            $service = app(CertificateService::class);
            $service->flagStudent($certificate);
            $this->batch->refresh();
        }
    }

    public function unflagStudent(int $certificateId): void
    {
        $certificate = Certificate::find($certificateId);
        if ($certificate && $certificate->batch_id === $this->batch->id) {
            $service = app(CertificateService::class);
            $service->unflagStudent($certificate);
            $this->batch->refresh();
        }
    }
}
