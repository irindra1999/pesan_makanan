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
        Schema::table('students', function (Blueprint $table) {
            $table->string('birth_place_date')->nullable()->after('name');
            $table->decimal('grade_pai', 5, 2)->nullable()->after('average_grade');
            $table->decimal('grade_pkn', 5, 2)->nullable()->after('grade_pai');
            $table->decimal('grade_indo', 5, 2)->nullable()->after('grade_pkn');
            $table->decimal('grade_mtk', 5, 2)->nullable()->after('grade_indo');
            $table->decimal('grade_sejarah', 5, 2)->nullable()->after('grade_mtk');
            $table->decimal('grade_inggris', 5, 2)->nullable()->after('grade_sejarah');
            $table->decimal('grade_seni', 5, 2)->nullable()->after('grade_inggris');
            $table->decimal('grade_penjas', 5, 2)->nullable()->after('grade_seni');
            $table->decimal('grade_sunda', 5, 2)->nullable()->after('grade_penjas');
            $table->decimal('grade_simkomdig', 5, 2)->nullable()->after('grade_sunda');
            $table->decimal('grade_dasar_keahlian', 5, 2)->nullable()->after('grade_simkomdig');
            $table->decimal('grade_kompetensi_keahlian', 5, 2)->nullable()->after('grade_dasar_keahlian');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'birth_place_date',
                'grade_pai',
                'grade_pkn',
                'grade_indo',
                'grade_mtk',
                'grade_sejarah',
                'grade_inggris',
                'grade_seni',
                'grade_penjas',
                'grade_sunda',
                'grade_simkomdig',
                'grade_dasar_keahlian',
                'grade_kompetensi_keahlian'
            ]);
        });
    }
};
