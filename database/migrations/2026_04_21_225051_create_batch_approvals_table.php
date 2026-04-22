<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('batch_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('certificate_batches')->cascadeOnDelete();
            $table->foreignId('signer_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('approved_at');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['batch_id', 'signer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_approvals');
    }
};
