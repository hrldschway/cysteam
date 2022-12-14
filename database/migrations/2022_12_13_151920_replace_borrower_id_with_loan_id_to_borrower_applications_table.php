<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReplaceBorrowerIdWithLoanIdToBorrowerApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrower_applications', function (Blueprint $table) {
            DB::table('borrower_applications')->truncate();

            $table->dropForeign('borrower_applications_borrower_id_foreign');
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
        Schema::table('borrower_applications', function (Blueprint $table) {
            DB::table('borrower_applications')->truncate();

            $table->dropForeign('borrower_applications_loan_id_foreign');
            $table->dropColumn('loan_id');

            $table->foreignId('borrower_id')->after('id');
            $table->foreign('borrower_id')->references('id')->on('borrowers');
        });
    }
}
