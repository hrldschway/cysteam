<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanFundsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_funds', function (Blueprint $table) {
            $table->id();
			$table->string('name')->nullable();
			$table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('total_amount', 15, 2); // e.g., 1,000,000.00
            $table->decimal('available_amount', 15, 2);
            $table->timestamps();

			$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_funds');
    }
}
