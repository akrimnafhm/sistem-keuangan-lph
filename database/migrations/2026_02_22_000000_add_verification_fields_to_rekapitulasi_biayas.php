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
            $table->string('verified_name')->nullable()->comment('Nama yang menandatangani');
            $table->string('verified_position')->nullable()->comment('Posisi/Jabatan yang menandatangani');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('rekapitulasi_biayas', function (Blueprint $table) {
            $table->dropColumn('verified_name');
            $table->dropColumn('verified_position');
        });
    }
};
