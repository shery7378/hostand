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
        Schema::table('users', function (Blueprint $table) {
            $table->string('telephone_number')->nullable()->after('phone_number');
            $table->string('company_name')->nullable()->after('telephone_number');
            $table->string('vat_tax_code')->nullable()->after('company_name');
            $table->text('residential_address')->nullable()->after('vat_tax_code');
            $table->string('certified_email')->nullable()->after('residential_address');
            $table->string('sdi')->nullable()->after('certified_email');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'telephone_number',
                'company_name',
                'vat_tax_code',
                'residential_address',
                'certified_email',
                'sdi'
            ]);
        });
    }
};
