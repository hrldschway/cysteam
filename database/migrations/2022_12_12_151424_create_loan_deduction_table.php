<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanDeductionTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_deduction', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_disclosure_id');
            $table->string('loan_deduction_type');
            $table->decimal('amount', 16,2);
            $table->timestamps();

            $table->foreign('loan_disclosure_id')->references('id')->on('loan_disclosures');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_deduction');
    }
}
