<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('plan', ['free', 'pro', 'enterprise'])->default('free')->after('email');
            $table->string('custom_domain')->nullable()->after('theme_color');
            $table->boolean('domain_verified')->default(false)->after('custom_domain');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['plan', 'custom_domain', 'domain_verified']);
        });
    }
};
