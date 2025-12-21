<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('showroom_slug')->nullable()->unique()->after('company_description');
            $table->boolean('showroom_enabled')->default(false)->after('showroom_slug');
            $table->string('theme_color', 7)->nullable()->default('#6366f1')->after('showroom_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['showroom_slug', 'showroom_enabled', 'theme_color']);
        });
    }
};
