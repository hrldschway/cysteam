<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUseSalespersonDiscountColumnToSalespersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('salespersons', function (Blueprint $table) {
            $table->boolean('use_salesperson_discount')->default(false)->after('is_salesperson_items');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salespersons', function (Blueprint $table) {
            $table->dropColumn('use_salesperson_discount');
        });
    }
}
