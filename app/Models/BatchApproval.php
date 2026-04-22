<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BatchApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'signer_id',
        'approved_at',
        'note',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(CertificateBatch::class, 'batch_id');
    }

    public function signer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'signer_id');
    }

    protected static function booted(): void
    {
        static::created(function (BatchApproval $approval) {
            $batch = $approval->batch;
            $batch->increment('approvals_count');
            $batch->updateApprovalStatus();
        });

        static::deleted(function (BatchApproval $approval) {
            $batch = $approval->batch;
            $batch->decrement('approvals_count');
            $batch->updateApprovalStatus();
        });
    }
}
