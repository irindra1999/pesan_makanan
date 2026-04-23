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
        if (! Schema::hasColumn('students', 'guardian_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->string('guardian_name')->nullable()->after('exam_number');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('students', 'guardian_name')) {
            Schema::table('students', function (Blueprint $table) {
                $table->dropColumn('guardian_name');
            });
        }
    }
};
