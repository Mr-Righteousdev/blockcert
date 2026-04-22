<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('certificate_batches', function (Blueprint $table) {
            $table->integer('required_signatures')->default(1)->after('approvals_count');
            $table->integer('current_signatures')->default(0)->after('required_signatures');
            $table->boolean('signature_required')->default(false)->after('current_signatures');
        });

        Schema::create('batch_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('certificate_batches')->cascadeOnDelete();
            $table->foreignId('signer_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('signed_at');
            $table->timestamps();

            $table->unique(['batch_id', 'signer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('batch_signatures');

        Schema::table('certificate_batches', function (Blueprint $table) {
            $table->dropColumn([
                'required_signatures',
                'current_signatures',
                'signature_required',
            ]);
        });
    }
};
