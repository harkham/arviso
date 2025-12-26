<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            // Make status nullable. 
            // We redefine the enum to include the nullable property.
            $table->enum('status', ['available', 'out_of_stock', 'coming_soon', 'discontinued'])
                  ->nullable()
                  ->change();
        });
    }

    public function down(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            // Revert is risky if nulls exist, but technically we would make it not null.
            // For safety, we keep it nullable in down too, or defined logic to handle nulls.
            // Here we just try to revert to default if possible.
        });
    }
};
