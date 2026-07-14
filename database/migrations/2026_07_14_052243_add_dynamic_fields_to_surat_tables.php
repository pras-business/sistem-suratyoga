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
        Schema::table('jenis_surat', function (Blueprint $table) {
            $table->json('form_fields')->nullable()->after('template_surat');
        });

        Schema::table('pengajuan_surat', function (Blueprint $table) {
            $table->json('data_isian')->nullable()->after('keterangan_tambahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('surat_tables', function (Blueprint $table) {
            //
        });
    }
};
