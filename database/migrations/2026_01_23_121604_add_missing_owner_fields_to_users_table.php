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
            // Check if columns exist before adding them to avoid errors
            if (!Schema::hasColumn('users', 'telephone_number')) {
                $table->string('telephone_number')->nullable()->after('phone_number');
            }
            if (!Schema::hasColumn('users', 'company_name')) {
                $table->string('company_name')->nullable()->after('telephone_number');
            }
            if (!Schema::hasColumn('users', 'vat_tax_code')) {
                $table->string('vat_tax_code')->nullable()->after('company_name');
            }
            if (!Schema::hasColumn('users', 'residential_address')) {
                $table->text('residential_address')->nullable()->after('vat_tax_code');
            }
            if (!Schema::hasColumn('users', 'certified_email')) {
                $table->string('certified_email')->nullable()->after('residential_address');
            }
            if (!Schema::hasColumn('users', 'sdi')) {
                $table->string('sdi')->nullable()->after('certified_email');
            }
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
            $columns = ['telephone_number', 'company_name', 'vat_tax_code', 'residential_address', 'certified_email', 'sdi'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
