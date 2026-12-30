<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * An optional home-page tab that overrides the URL-based one. Only 'playroom' is
     * used today; null means "decide from the URL" (Mini-PC or Live).
     */
    public function up(): void
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->string('tab', 16)->nullable()->after('hidden');
        });
    }

    public function down(): void
    {
        Schema::table('websites', function (Blueprint $table) {
            $table->dropColumn('tab');
        });
    }
};
