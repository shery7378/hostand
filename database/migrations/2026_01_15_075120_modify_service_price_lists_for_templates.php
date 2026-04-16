<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Drop the unique constraint/index if it exists (using raw SQL to avoid errors if it doesn't exist)
        // Check statistics table which covers both unique indexes and constraints in MySQL
        $indexExists = DB::select("
            SELECT COUNT(*) as count 
            FROM information_schema.statistics 
            WHERE table_schema = DATABASE() 
            AND table_name = 'service_price_lists' 
            AND index_name = 'unique_service_owner_price'
        ");
        
        if ($indexExists[0]->count > 0) {
            DB::statement('ALTER TABLE service_price_lists DROP INDEX unique_service_owner_price');
        }
        
        // Use raw SQL to modify the column to be nullable (avoids DBAL dependency issue)
        DB::statement('ALTER TABLE service_price_lists MODIFY owner_id INT NULL');
        
        // Add unique index for templates (service_type_id + parent_id where owner_id IS NULL)
        // This will be handled at application level since MySQL doesn't support partial unique indexes easily
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Use raw SQL to restore the column to NOT NULL (avoids DBAL dependency issue)
        DB::statement('ALTER TABLE service_price_lists MODIFY owner_id INT NOT NULL');
        
        Schema::table('service_price_lists', function (Blueprint $table) {
            // Restore original unique constraint
            $table->unique(['service_type_id', 'owner_id', 'parent_id'], 'unique_service_owner_price');
        });
    }
};
