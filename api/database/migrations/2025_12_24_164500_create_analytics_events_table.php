<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('analytics_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Owner of the model/event
            $table->foreignId('model_id')->nullable()->constrained('models_3d')->onDelete('cascade');
            $table->string('event_type'); // e.g. 'ar_activation', 'scan', 'share'
            $table->json('metadata')->nullable();
            $table->string('ip_hash')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'event_type']);
            $table->index(['created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('analytics_events');
    }
};
