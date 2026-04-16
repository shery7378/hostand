<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateAllTimestampsToGmt1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tables = [
            'users',
            'properties',
            'property_units',
            'tenants',
            'invoices',
            'invoice_payments',
            'expenses',
            'maintenance_requests',
            'maintainers',
            'contacts',
            'notice_boards',
            'supports',
            'support_replies',
            'coupons',
            'coupon_histories',
            'package_transactions',
            'notifications',
            'logged_histories'
        ];

        foreach ($tables as $table) {
            // Check if table exists
            if (Schema::hasTable($table)) {
                DB::statement("UPDATE `{$table}` SET 
                    created_at = DATE_ADD(created_at, INTERVAL 1 HOUR),
                    updated_at = DATE_ADD(updated_at, INTERVAL 1 HOUR)
                WHERE created_at IS NOT NULL");
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        $tables = [
            'users',
            'properties',
            'property_units',
            'tenants',
            'invoices',
            'invoice_payments',
            'expenses',
            'maintenance_requests',
            'maintainers',
            'contacts',
            'notice_boards',
            'supports',
            'support_replies',
            'coupons',
            'coupon_histories',
            'package_transactions',
            'notifications',
            'logged_histories'
        ];

        foreach ($tables as $table) {
            // Check if table exists
            if (Schema::hasTable($table)) {
                DB::statement("UPDATE `{$table}` SET 
                    created_at = DATE_SUB(created_at, INTERVAL 1 HOUR),
                    updated_at = DATE_SUB(updated_at, INTERVAL 1 HOUR)
                WHERE created_at IS NOT NULL");
            }
        }
    }
}
