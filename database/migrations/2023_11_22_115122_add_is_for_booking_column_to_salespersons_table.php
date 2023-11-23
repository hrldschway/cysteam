<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsForBookingColumnToSalespersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('salespersons', function (Blueprint $table) {
            $table->boolean('is_for_booking')->default(0)->after('use_salesperson_discount');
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
            $table->dropColumn('is_for_booking');
        });
    }
}
