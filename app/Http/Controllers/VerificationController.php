<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;

class VerificationController extends Controller
{
    public function verify(Request $request, ?string $hash = null)
    {
        if ($hash) {
            return $this->verifyHash($hash);
        }

        $hash = $request->get('hash');

        if ($hash) {
            return $this->verifyHash($hash);
        }

        return view('verify.index');
    }

    public function verifyHash(string $hash)
    {
        $certificate = Certificate::where('certificate_hash', $hash)
            ->where('status', 'active')
            ->first();

        if (! $certificate) {
            return view('verify.invalid', [
                'hash' => $hash,
                'message' => 'Certificate not found or has been revoked.',
            ]);
        }

        if ($certificate->isRevoked()) {
            return view('verify.invalid', [
                'hash' => $hash,
                'message' => 'This certificate has been revoked.',
                'certificate' => $certificate,
            ]);
        }

        $institution = $certificate->institution;

        return view('verify.verified', [
            'certificate' => $certificate,
            'institution' => $institution,
        ]);
    }
}
