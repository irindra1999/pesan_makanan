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
        if (! Schema::hasColumn('settings', 'skl_letter_date')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->date('skl_letter_date')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('settings', 'skl_letter_date')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('skl_letter_date');
            });
        }
    }
};
