<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Service notes added by admin when assigning – shown to operators in the detail modal.
     */
    public function up()
    {
        if (!Schema::hasColumn('maintenance_requests', 'admin_notes')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->text('admin_notes')->nullable()->after('notes');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (Schema::hasColumn('maintenance_requests', 'admin_notes')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->dropColumn('admin_notes');
            });
        }
    }
};
