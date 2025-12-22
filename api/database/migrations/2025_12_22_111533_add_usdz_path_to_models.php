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
            $table->string('usdz_path')->nullable()->after('file_path');
            $table->enum('conversion_status', ['none', 'pending', 'processing', 'completed', 'failed'])
                  ->default('none')
                  ->after('usdz_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            $table->dropColumn(['usdz_path', 'conversion_status']);
        });
    }
};
