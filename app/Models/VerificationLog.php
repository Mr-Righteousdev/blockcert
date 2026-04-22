<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VerificationLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'certificate_id',
        'queried_hash',
        'result',
        'verifier_ip',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificate::class);
    }

    public static function logVerification(?Certificate $certificate, string $hash, string $ip): self
    {
        return self::create([
            'certificate_id' => $certificate?->id,
            'queried_hash' => $hash,
            'result' => $certificate && $certificate->isActive() ? 'verified' : 'invalid',
            'verifier_ip' => $ip,
            'verified_at' => now(),
        ]);
    }

    public function isVerified(): bool
    {
        return $this->result === 'verified';
    }
}
