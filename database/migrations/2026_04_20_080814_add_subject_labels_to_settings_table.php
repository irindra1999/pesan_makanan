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
        Schema::table('settings', function (Blueprint $table) {
            $table->string('label_pai')->default('Pendidikan Agama dan Budi Pekerti')->after('skl_basis_text');
            $table->string('label_pkn')->default('Pendidikan Pancasila dan Kewarganegaraan')->after('label_pai');
            $table->string('label_indo')->default('Bahasa Indonesia')->after('label_pkn');
            $table->string('label_mtk')->default('Matematika')->after('label_indo');
            $table->string('label_sejarah')->default('Sejarah Indonesia')->after('label_mtk');
            $table->string('label_inggris')->default('Bahasa Inggris dan Bahasa Asing Lainnya')->after('label_sejarah');
            $table->string('label_seni')->default('Seni Budaya')->after('label_inggris');
            $table->string('label_penjas')->default('Pendidikan Jasmani, Olahraga dan Kesehatan')->after('label_seni');
            $table->string('label_sunda')->default('Bahasa Sunda')->after('label_penjas');
            $table->string('label_simkomdig')->default('Simulasi dan Komunikasi Digital')->after('label_sunda');
            $table->string('label_dasar_keahlian')->default('Dasar Program Keahlian')->after('label_simkomdig');
            $table->string('label_kompetensi_keahlian')->default('Kompetensi Keahlian')->after('label_dasar_keahlian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'label_pai', 'label_pkn', 'label_indo', 'label_mtk', 'label_sejarah', 'label_inggris',
                'label_seni', 'label_penjas', 'label_sunda', 'label_simkomdig', 'label_dasar_keahlian', 'label_kompetensi_keahlian'
            ]);
        });
    }
};
