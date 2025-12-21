<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            $table->decimal('price', 10, 2)->nullable()->after('visibility');
            $table->string('currency', 3)->default('EUR')->after('price');
            $table->json('specifications')->nullable()->after('currency');
            $table->string('category')->nullable()->after('specifications');
            $table->text('long_description')->nullable()->after('description');
            $table->enum('status', ['available', 'out_of_stock', 'coming_soon', 'discontinued'])->default('available')->after('category');
        });
    }

    public function down(): void
    {
        Schema::table('models_3d', function (Blueprint $table) {
            $table->dropColumn(['price', 'currency', 'specifications', 'category', 'long_description', 'status']);
        });
    }
};
