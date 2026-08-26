<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('practice_areas', function (Blueprint $table) {
            $table->string('banner_image')->nullable()->after('image');
            $table->string('cta_image')->nullable()->after('banner_image');
        });
    }

    public function down(): void
    {
        Schema::table('practice_areas', function (Blueprint $table) {
            $table->dropColumn(['banner_image', 'cta_image']);
        });
    }
};
