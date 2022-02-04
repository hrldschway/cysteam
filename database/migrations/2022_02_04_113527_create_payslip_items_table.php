<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayslipItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payslip_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payslip_id');
            $table->unsignedBigInteger('employee_schedule_id')->nullable();
            $table->unsignedBigInteger('employee_shift_holiday_id')->nullable();
            $table->date('date_at');
            $table->time('start_at')->nullable();
            $table->time('end_at')->nullable();
            $table->decimal('hours')->nullable();
            $table->decimal('amount', 16,2)->nullable();
            $table->boolean('is_approved')->default(0);

            $table->foreign('payslip_id')->references('id')->on('payslips')->onDelete('cascade');
            $table->foreign('employee_schedule_id')->references('id')->on('employee_schedules')->onDelete('cascade');
            $table->foreign('employee_shift_holiday_id')->references('id')->on('employee_shift_holidays')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payslip_items');
    }
}
