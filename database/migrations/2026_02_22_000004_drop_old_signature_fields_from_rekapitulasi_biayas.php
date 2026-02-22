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
            // Drop old fields yang sudah tidak digunakan
            $table->dropColumn(['signed_by', 'verified_name', 'verified_position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekapitulasi_biayas', function (Blueprint $table) {
            // Restore old fields if rollback
            $table->string('signed_by')->nullable()->after('finalized_at');
            $table->string('verified_name')->nullable()->after('signed_by');
            $table->string('verified_position')->nullable()->after('verified_name');
        });
    }
};
