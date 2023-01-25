<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReplaceBorrowerIdWithLoanIdToCollateralsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collaterals', function (Blueprint $table) {
            DB::table('collaterals')->truncate();
            DB::table('collateral_atms')->truncate();
            DB::table('collateral_land_titles')->truncate();
            DB::table('collateral_pdcs')->truncate();

            $table->dropForeign('collaterals_borrower_id_foreign');
            $table->dropColumn('borrower_id');

            $table->foreignId('loan_id')->after('id');
            $table->foreign('loan_id')->references('id')->on('loans');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collaterals', function (Blueprint $table) {
            DB::table('collaterals')->truncate();
            DB::table('collateral_atms')->truncate();
            DB::table('collateral_land_titles')->truncate();
            DB::table('collateral_pdcs')->truncate();

            $table->dropForeign('collaterals_loan_id_foreign');
            $table->dropColumn('loan_id');

            $table->foreignId('borrower_id')->after('id');
            $table->foreign('borrower_id')->references('id')->on('borrowers');
        });
    }
}
