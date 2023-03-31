<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSalespersonIdColumnToTruckingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('truckings', function (Blueprint $table) {
            $table->unsignedBigInteger('salesperson_id')->nullable()->after('id');

            $table->foreign('salesperson_id')->references('id')->on('salespersons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('truckings', function (Blueprint $table) {
            $table->dropForeign('truckings_salesperson_id_foreign');
            $table->dropColumn('salesperson_id');
        });
    }
}
