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
        Schema::table('users', function (Blueprint $table) {
            // Showroom visibility: public, private (link only), password (link + password)
            $table->enum('showroom_visibility', ['public', 'private', 'password'])->default('public')->after('showroom_enabled');
            
            // Private token (UUID) for private/password showrooms
            $table->string('showroom_private_token', 36)->nullable()->unique()->after('showroom_visibility');
            
            // Hashed password for password-protected showrooms
            $table->string('showroom_password')->nullable()->after('showroom_private_token');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['showroom_visibility', 'showroom_private_token', 'showroom_password']);
        });
    }
};
