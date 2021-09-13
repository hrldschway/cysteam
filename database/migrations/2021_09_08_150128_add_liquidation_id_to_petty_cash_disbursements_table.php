<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLiquidationIdToPettyCashDisbursementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('petty_cash_disbursements', function (Blueprint $table) {
            $table->unsignedBigInteger('liquidation_id')->after('account_title_id')->nullable();

            $table->foreign('liquidation_id')->references('id')->on('liquidations')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('petty_cash_disbursements', function (Blueprint $table) {
            $table->dropForeign(['liquidation_id']);
            $table->dropColumn('liquidation_id');
        });
    }
}
