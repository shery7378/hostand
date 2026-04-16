<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Allow same service to be assigned to cleaning staff (maintainer_id) + rider (rider_id).
     */
    public function up()
    {
        if (!Schema::hasColumn('maintenance_requests', 'rider_id')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->integer('rider_id')->nullable()->default(0)->after('maintainer_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        if (Schema::hasColumn('maintenance_requests', 'rider_id')) {
            Schema::table('maintenance_requests', function (Blueprint $table) {
                $table->dropColumn('rider_id');
            });
        }
    }
};
