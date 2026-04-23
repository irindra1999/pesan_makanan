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
        if (! Schema::hasColumn('settings', 'skl_intro_text')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->text('skl_intro_text')->nullable();
            });
        }

        if (! Schema::hasColumn('settings', 'skl_pleno_text')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->text('skl_pleno_text')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('settings', 'skl_intro_text')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('skl_intro_text');
            });
        }

        if (Schema::hasColumn('settings', 'skl_pleno_text')) {
            Schema::table('settings', function (Blueprint $table) {
                $table->dropColumn('skl_pleno_text');
            });
        }
    }
};
