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
        Schema::table('models_3d', function (Blueprint $table) {
            // Allow embedding this model on external websites
            $table->boolean('embed_enabled')->default(false)->after('ar_scale_locked');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            $table->dropColumn('embed_enabled');
        });
    }
};
