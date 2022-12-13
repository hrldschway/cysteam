<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAmortizationSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('amortization_schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('loan_id');
            $table->string('year');
            $table->string('month');
            $table->date('due_date');
            $table->decimal('principal_amount', 16, 2);
            $table->decimal('interest', 16, 2);
            $table->decimal('vat', 16, 2);
            $table->decimal('total_payment', 16, 2);
            $table->decimal('running_balance', 16, 2);
            $table->timestamps();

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
        Schema::dropIfExists('amortization_schedules');
    }
}
