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
            $table->string('signature_hash', 64)->nullable()->after('sisa_margin');
            $table->timestamp('signature_date')->nullable()->after('signature_hash');
            $table->string('signed_by')->nullable()->after('signature_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekapitulasi_biayas', function (Blueprint $table) {
            $table->dropColumn(['signature_hash', 'signature_date', 'signed_by']);
        });
    }
};
