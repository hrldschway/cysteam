<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalaryLoanDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('salary_loan_details', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('loan_id');
            $table->text('employer_name');
            $table->text('job_title');
            $table->text('employment_length');
            $table->decimal('monthly_income', 15, 2);
            $table->timestamps();

			$table->foreign('loan_id')->references('id')->on('loans')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('salary_loan_details');
    }
}
