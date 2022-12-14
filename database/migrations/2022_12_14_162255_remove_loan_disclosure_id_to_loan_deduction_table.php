<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveLoanDisclosureIdToLoanDeductionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_deduction', function (Blueprint $table) {
            DB::table('loan_deduction')->truncate();
            $table->dropForeign('loan_deduction_loan_disclosure_id_foreign');
            $table->dropColumn('loan_disclosure_id');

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
        Schema::table('loan_deduction', function (Blueprint $table) {
            $table->foreignId('loan_disclosure_id')->after('id');
            $table->foreign('loan_disclosure_id')->references('id')->on('loan_disclosures');

            $table->dropForeign('loan_deduction_loan_id_foreign');
            $table->dropColumn('loan_id');
        });
    }
}
