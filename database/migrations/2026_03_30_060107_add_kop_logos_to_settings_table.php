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
        if (! Schema::hasColumn('settings', 'kop_logo_left')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('kop_logo_left')->nullable();
            });
        }
        if (! Schema::hasColumn('settings', 'kop_logo_right')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->string('kop_logo_right')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('settings', 'kop_logo_left')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('kop_logo_left');
            });
        }
        if (Schema::hasColumn('settings', 'kop_logo_right')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('kop_logo_right');
            });
        }
    }
};
