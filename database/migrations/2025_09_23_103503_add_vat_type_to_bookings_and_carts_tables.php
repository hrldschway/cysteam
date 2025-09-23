<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVatTypeToBookingsAndCartsTables extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->enum('vat_type', ['vat_sale', 'zero_rated', 'vat_exempt'])
                  ->default('vat_sale')
                  ->after('is_custom_price');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->enum('vat_type', ['vat_sale', 'zero_rated', 'vat_exempt'])
                  ->default('vat_sale')
                  ->after('module');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });

        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('vat_type');
        });
    }
}
