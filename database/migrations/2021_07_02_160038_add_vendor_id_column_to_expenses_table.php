<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddVendorIdColumnToExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('payee')->nullable()->change();

            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
            
            $table->unsignedBigInteger('vendor_id')->after('trucking_id')->nullable();

            $table->foreign('vendor_id')->references('id')->on('vendors');

            DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->string('payee')->nullable(false)->change();

            $table->dropForeign(['vendor_id']);
            $table->dropColumn('vendor_id');
        });
    }
}
