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
        if (! Schema::hasColumn('settings', 'kop_line_3')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('kop_line_3')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('settings', 'kop_line_3')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('kop_line_3');
            });
        }
    }
};
