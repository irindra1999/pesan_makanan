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
            $table->string('label_category_nasional')->default('Muatan Nasional')->after('label_kompetensi_keahlian');
            $table->string('label_category_kewilayahan')->default('Muatan Kewilayahan')->after('label_category_nasional');
            $table->string('label_category_kejuruan')->default('Muatan Peminatan Kejuruan')->after('label_category_kewilayahan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['label_category_nasional', 'label_category_kewilayahan', 'label_category_kejuruan']);
        });
    }
};
