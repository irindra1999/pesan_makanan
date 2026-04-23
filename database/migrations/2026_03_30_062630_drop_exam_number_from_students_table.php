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
        if (Schema::hasColumn('students', 'exam_number')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropUnique('students_exam_number_unique');
                $table->dropColumn('exam_number');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('students', 'exam_number')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('exam_number')->unique()->nullable();
            });
        }
    }
};
