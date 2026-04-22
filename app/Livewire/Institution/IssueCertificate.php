<?php

namespace App\Livewire\Institution;

use App\Services\CertificateService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class IssueCertificate extends Component
{
    public string $student_name = '';

    public string $student_id_number = '';

    public string $programme = '';

    public string $award = '';

    public string $grade = '';

    public string $graduation_year = '';

    public bool $isSubmitting = false;

    public ?object $certificate = null;

    public ?string $qrCode = null;

    protected function rules(): array
    {
        return [
            'student_name' => ['required', 'string', 'max:255'],
            'student_id_number' => ['required', 'string', 'max:100', 'unique:certificates,student_id_number'],
            'programme' => ['required', 'string', 'max:255'],
            'award' => ['required', 'string', 'max:100'],
            'grade' => ['required', 'string', 'max:100'],
            'graduation_year' => ['required', 'integer', 'min:1900', 'max:2100'],
        ];
    }

    protected function messages(): array
    {
        return [
            'student_id_number.unique' => 'A certificate has already been issued for this student ID.',
        ];
    }

    public function render()
    {
        return view('livewire.institution.issue-certificate');
    }

    public function submit()
    {
        $this->isSubmitting = true;

        $this->validate();

        $user = Auth::user();
        $institution = $user->institution;

        if (! $institution || ! $institution->isApproved()) {
            $this->addError('institution', 'Your institution is not approved to issue certificates.');
            $this->isSubmitting = false;

            return;
        }

        $certificateService = app(CertificateService::class);

        $certificate = $certificateService->issueSingle([
            'student_name' => $this->student_name,
            'student_id_number' => $this->student_id_number,
            'programme' => $this->programme,
            'award' => $this->award,
            'grade' => $this->grade,
            'graduation_year' => $this->graduation_year,
            'institution_id' => $institution->id,
        ], $institution);

        $this->certificate = $certificate;
        $this->qrCode = $certificateService->getQRCodeDataUrl($certificate->certificate_hash);

        $this->isSubmitting = false;
    }

    public function resetForm()
    {
        $this->student_name = '';
        $this->student_id_number = '';
        $this->programme = '';
        $this->award = '';
        $this->grade = '';
        $this->graduation_year = '';
        $this->certificate = null;
        $this->qrCode = null;
    }
}
