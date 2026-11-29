<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('v2_user') || Schema::hasColumn('v2_user', 'admin_permissions')) {
            return;
        }
        Schema::table('v2_user', function (Blueprint $table) {
            $table->text('admin_permissions')->nullable()->after('is_staff');
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('v2_user') && Schema::hasColumn('v2_user', 'admin_permissions')) {
            Schema::table('v2_user', function (Blueprint $table) {
                $table->dropColumn('admin_permissions');
            });
        }
    }
};
