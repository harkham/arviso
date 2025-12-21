<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#6366f1');
            $table->integer('sort_order')->default(0);
            $table->timestamps();
            
            $table->index(['user_id', 'sort_order']);
        });

        Schema::table('models_3d', function (Blueprint $table) {
            $table->foreignId('collection_id')->nullable()->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            $table->dropColumn('collection_id');
        });
        
        Schema::dropIfExists('collections');
    }
};
