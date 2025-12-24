<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('model_views', function (Blueprint $table) {
            $table->string('country_code', 2)->nullable()->after('ip_hash');
            $table->string('city')->nullable()->after('country_code');
            $table->string('device_type')->nullable()->after('city'); // mobile, tablet, desktop
            $table->string('referrer_domain')->nullable()->after('referrer');
        });
    }

    public function down()
    {
        Schema::table('model_views', function (Blueprint $table) {
            $table->dropColumn(['country_code', 'city', 'device_type', 'referrer_domain']);
        });
    }
};
