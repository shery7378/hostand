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
        if (!Schema::hasTable('service_price_lists')) {
            Schema::create('service_price_lists', function (Blueprint $table) {
            $table->id();
            $table->integer('service_type_id'); // FK to types table (where type='invoice' or 'issue')
            $table->integer('owner_id'); // FK to users table (where type='owner')
            $table->decimal('price_1', 10, 2)->default(0.00); // First price list
            $table->decimal('price_2', 10, 2)->default(0.00); // Second price list
            $table->decimal('price_3', 10, 2)->default(0.00); // Third price list
            $table->decimal('price_4', 10, 2)->default(0.00); // Fourth price list
            $table->decimal('price_5', 10, 2)->default(0.00); // Fifth price list
            $table->integer('assigned_price_list')->nullable()->default(1); // Which price (1-5) is currently assigned
            $table->integer('parent_id')->default(0);
            $table->timestamps();
            
            // Ensure unique combination: one price list per service per owner
            $table->unique(['service_type_id', 'owner_id', 'parent_id'], 'unique_service_owner_price');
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
        Schema::dropIfExists('service_price_lists');
    }
};
