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
        Schema::create('analytics_daily', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->unsignedBigInteger('model3d_id')->nullable();
            $table->date('date');
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('ar_launches')->default(0);
            $table->timestamps();
            
            // Unique constraint for daily aggregation
            $table->unique(['user_id', 'model3d_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_daily');
    }
};
