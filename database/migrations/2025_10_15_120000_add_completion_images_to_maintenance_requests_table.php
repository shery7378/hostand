<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('maintenance_requests', 'completion_images')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->json('completion_images')->nullable()->after('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('maintenance_requests', 'completion_images')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->dropColumn('completion_images');
            });
        }
    }
};

