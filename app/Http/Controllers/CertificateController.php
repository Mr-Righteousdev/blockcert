<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Services\CertificateService;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function view(Certificate $certificate)
    {
        $service = app(CertificateService::class);
        $qrCode = $service->getQRCodeDataUrl($certificate->certificate_hash);
        $institution = $certificate->institution;

        return view('livewire.institution.certificate-preview', [
            'certificate' => $certificate,
            'institution' => $institution,
            'qrCode' => $qrCode,
        ]);
    }

    public function download(Certificate $certificate)
    {
        $service = app(CertificateService::class);
        $qrCode = $service->getQRCodeDataUrl($certificate->certificate_hash);
        $institution = $certificate->institution;

        $pdf = Pdf::loadView('livewire.institution.certificate-preview', [
            'certificate' => $certificate,
            'institution' => $institution,
            'qrCode' => $qrCode,
        ]);

        $filename = 'certificate-'.$certificate->student_name.'.pdf';

        return $pdf->download($filename);
    }
}
