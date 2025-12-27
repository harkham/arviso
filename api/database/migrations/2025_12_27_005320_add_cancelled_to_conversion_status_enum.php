<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify the ENUM to add 'cancelled' status
        // SQLite doesn't support modify column and doesn't verify ENUMs (it's TEXT), so we can skip
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE models_3d MODIFY COLUMN conversion_status ENUM('none', 'pending', 'processing', 'completed', 'failed', 'cancelled') DEFAULT 'none'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First update any 'cancelled' values back to 'none'
        DB::table('models_3d')->where('conversion_status', 'cancelled')->update(['conversion_status' => 'none']);
        
        // Then remove 'cancelled' from the ENUM
        if (DB::getDriverName() !== 'sqlite') {
            DB::statement("ALTER TABLE models_3d MODIFY COLUMN conversion_status ENUM('none', 'pending', 'processing', 'completed', 'failed') DEFAULT 'none'");
        }
    }
};
