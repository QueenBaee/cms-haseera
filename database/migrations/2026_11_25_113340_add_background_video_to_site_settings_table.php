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
        Schema::table('site_settings', function (Blueprint $table) {
            $table->string('background_video')->nullable()->after('background_image');
            $table->string('background_youtube_url')->nullable()->after('background_video');
            $table->string('background_gdrive_url')->nullable()->after('background_youtube_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('site_settings', function (Blueprint $table) {
            $table->dropColumn([
                'background_video',
                'background_youtube_url',
                'background_gdrive_url',
            ]);
        });
    }
};
