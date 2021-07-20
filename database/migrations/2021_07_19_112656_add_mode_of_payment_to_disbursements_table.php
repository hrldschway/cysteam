<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModeOfPaymentToDisbursementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('disbursements', function (Blueprint $table) {
            $table->string('reference')->after('payable_transaction_id')->nullable();

            $table->string('particulars')->nullable()->change();
            $table->string('transaction')->nullable()->change();

            $table->after('particulars', function ($table) {
                $table->string('mode_of_payment')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('check_number')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('disbursements', function (Blueprint $table) {
            $table->dropColumn('reference');

            $table->string('particulars')->nullable(false)->change();
            $table->string('transaction')->nullable(false)->change();

            $table->dropColumn('mode_of_payment');
            $table->dropColumn('bank_name');
            $table->dropColumn('check_number');
        });
    }
}
