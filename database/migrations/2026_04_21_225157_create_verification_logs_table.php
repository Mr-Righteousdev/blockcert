<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('certificate_id')->nullable()->constrained()->nullOnDelete();
            $table->string('queried_hash');
            $table->enum('result', ['verified', 'invalid']);
            $table->string('verifier_ip');
            $table->timestamp('verified_at');
            $table->timestamps();

            $table->index('queried_hash');
            $table->index('verified_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_logs');
    }
};
