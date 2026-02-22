<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('rekapitulasi_biayas', function (Blueprint $table) {
            $table->foreignId('signatory_id')->nullable()->constrained('signatories')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekapitulasi_biayas', function (Blueprint $table) {
            $table->dropForeignIdFor(\App\Models\Signatory::class);
        });
    }
};
