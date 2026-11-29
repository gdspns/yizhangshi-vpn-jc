<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('v2_notice')) {
            return;
        }
        Schema::table('v2_notice', function (Blueprint $table) {
            if (!Schema::hasColumn('v2_notice', 'show_on_login')) {
                $table->boolean('show_on_login')->default(false)->after('show');
            }
            if (!Schema::hasColumn('v2_notice', 'title_en')) {
                $table->string('title_en')->nullable()->after('title');
            }
            if (!Schema::hasColumn('v2_notice', 'content_en')) {
                $table->text('content_en')->nullable()->after('content');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('v2_notice')) {
            return;
        }
        Schema::table('v2_notice', function (Blueprint $table) {
            foreach (['show_on_login', 'title_en', 'content_en'] as $column) {
                if (Schema::hasColumn('v2_notice', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
