<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateUserTimestampsToGmt1 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Update existing user timestamps to GMT+1
        // This adds 1 hour to existing timestamps if they were in UTC
        
        DB::statement("UPDATE users SET 
            created_at = DATE_ADD(created_at, INTERVAL 1 HOUR),
            updated_at = DATE_ADD(updated_at, INTERVAL 1 HOUR),
            email_verified_at = CASE 
                WHEN email_verified_at IS NOT NULL THEN DATE_ADD(email_verified_at, INTERVAL 1 HOUR)
                ELSE NULL 
            END
        WHERE created_at IS NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Revert by subtracting 1 hour
        DB::statement("UPDATE users SET 
            created_at = DATE_SUB(created_at, INTERVAL 1 HOUR),
            updated_at = DATE_SUB(updated_at, INTERVAL 1 HOUR),
            email_verified_at = CASE 
                WHEN email_verified_at IS NOT NULL THEN DATE_SUB(email_verified_at, INTERVAL 1 HOUR)
                ELSE NULL 
            END
        WHERE created_at IS NOT NULL");
    }
}
