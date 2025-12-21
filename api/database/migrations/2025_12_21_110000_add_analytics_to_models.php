<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add view_count to models_3d
        Schema::table('models_3d', function (Blueprint $table) {
            $table->unsignedInteger('view_count')->default(0)->after('status');
        });

        // Create model_views table for detailed tracking
        Schema::create('model_views', function (Blueprint $table) {
            $table->id();
            $table->foreignId('model_id')->constrained('models_3d')->onDelete('cascade');
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('referrer')->nullable();
            $table->timestamps();
            
            $table->index(['model_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('model_views');
        
        Schema::table('models_3d', function (Blueprint $table) {
            $table->dropColumn('view_count');
        });
    }
};
