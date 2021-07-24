<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTypeInPayableTransactions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->string('type')->after('balance');
			$table->unsignedBigInteger('reference_id')->after('remarks')->nullable();

			$table->foreign('reference_id')->references('id')->on('payable_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->dropColumn('type');
			$table->dropForeign(['reference_id']);
            $table->dropColumn('reference_id');
        });
    }
}
