<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fix: "Data too long for column 'access_other'" - allow longer access instructions.
     * Uses raw SQL to avoid doctrine/dbal (incompatible with Laravel 9 when using ->change()).
     *
     * @return void
     */
    public function up()
    {
        DB::statement('ALTER TABLE properties MODIFY access_other TEXT NULL');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement('ALTER TABLE properties MODIFY access_other VARCHAR(255) NULL');
    }
};
