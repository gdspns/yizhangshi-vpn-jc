<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('software_settings', 'android_download_url')) {
            Schema::table('software_settings', function (Blueprint $table) {
                $table->text('android_download_url')->nullable()->after('macos_download_url');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('software_settings', 'android_download_url')) {
            Schema::table('software_settings', function (Blueprint $table) {
                $table->dropColumn('android_download_url');
            });
        }
    }
};
