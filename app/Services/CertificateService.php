<?php

namespace App\Services;

use App\Mail\BatchApprovalRequested;
use App\Models\Certificate;
use App\Models\CertificateBatch;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class CertificateService
{
    public function generateHash(array $data): string
    {
        $stringToHash = implode('|', [
            $data['student_name'],
            $data['student_id_number'],
            $data['programme'],
            $data['award'],
            $data['grade'],
            $data['graduation_year'],
            $data['institution_id'],
            Str::random(16),
        ]);

        return hash('sha256', $stringToHash);
    }

    public function generateQRCode(string $hash): string
    {
        $verificationUrl = route('verify', ['hash' => $hash]);

        return base64_encode(
            QrCode::format('png')
                ->size(200)
                ->errorCorrection('H')
                ->generate($verificationUrl)
        );
    }

    public function getQRCodeDataUrl(string $hash): string
    {
        $verificationUrl = route('verify', ['hash' => $hash]);

        $png = QrCode::format('png')
            ->size(200)
            ->errorCorrection('H')
            ->generate($verificationUrl);

        return 'data:image/png;base64,'.base64_encode($png);
    }

    public function issueSingle(array $data, Institution $institution): Certificate
    {
        $hash = $this->generateHash($data);

        $certificate = Certificate::create([
            'institution_id' => $institution->id,
            'student_name' => $data['student_name'],
            'student_id_number' => $data['student_id_number'],
            'programme' => $data['programme'],
            'award' => $data['award'],
            'grade' => $data['grade'],
            'graduation_year' => $data['graduation_year'],
            'certificate_hash' => $hash,
            'status' => 'active',
            'issued_at' => now(),
        ]);

        return $certificate;
    }

    public function processBatch(array $students, Institution $institution, ?string $label = null, int $requiredSignatures = 1): CertificateBatch
    {
        $batchNumber = 'BATCH-'.strtoupper(Str::random(8));

        $batch = CertificateBatch::create([
            'institution_id' => $institution->id,
            'created_by' => auth()->id(),
            'label' => $label ?? $batchNumber,
            'batch_number' => $batchNumber,
            'status' => $requiredSignatures > 1 ? CertificateBatch::STATUS_PENDING_REVIEW : CertificateBatch::STATUS_PENDING,
            'total_count' => count($students),
            'processed_count' => 0,
            'required_approvals' => 1,
            'approvals_count' => 0,
            'required_signatures' => $requiredSignatures,
            'current_signatures' => 0,
            'signature_required' => $requiredSignatures > 1,
        ]);

        foreach ($students as $student) {
            $hash = $this->generateHash($student);

            Certificate::create([
                'batch_id' => $batch->id,
                'institution_id' => $institution->id,
                'student_name' => $student['student_name'],
                'student_id_number' => $student['student_id_number'],
                'programme' => $student['programme'],
                'award' => $student['award'],
                'grade' => $student['grade'],
                'graduation_year' => $student['graduation_year'],
                'certificate_hash' => $hash,
                'status' => 'pending',
            ]);
        }

        if ($requiredSignatures > 1) {
            $this->notifySigners($batch);
        }

        return $batch;
    }

    public function notifySigners(CertificateBatch $batch): void
    {
        $signers = User::where('role', 'signer')
            ->where('institution_id', $batch->institution_id)
            ->get();

        foreach ($signers as $signer) {
            Mail::to($signer->email)->queue(
                new BatchApprovalRequested($batch)
            );
        }
    }

    public function approveBatch(CertificateBatch $batch): void
    {
        $batch->certificates()->update([
            'status' => 'active',
            'issued_at' => now(),
        ]);

        $batch->update([
            'status' => CertificateBatch::STATUS_APPROVED,
            'issued_at' => now(),
        ]);
    }

    public function rejectBatch(CertificateBatch $batch): void
    {
        $batch->certificates()->delete();

        $batch->update([
            'status' => CertificateBatch::STATUS_REJECTED,
        ]);
    }

    public function removeStudentFromBatch(Certificate $certificate): void
    {
        $batch = $certificate->batch;

        $certificate->delete();

        $batch->decrement('total_count');
        $batch->save();
    }

    public function flagStudent(Certificate $certificate): void
    {
        $certificate->update([
            'status' => 'flagged',
        ]);
    }

    public function unflagStudent(Certificate $certificate): void
    {
        $certificate->update([
            'status' => 'pending',
        ]);
    }

    public function addSignatureToBatch(CertificateBatch $batch, User $signer): void
    {
        $batch->addSignature($signer);
    }
}
