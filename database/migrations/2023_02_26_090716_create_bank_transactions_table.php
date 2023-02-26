<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBankTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bank_transactions', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('bank_id');
			$table->unsignedBigInteger('user_id');
			$table->string('type'); // 'debit' or 'credit'
            $table->string('description');
            $table->decimal('amount', 16, 2);
			$table->string('bank_date');
            $table->timestamps();

			$table->foreign('bank_id')->references('id')->on('banks')->onDelete('cascade');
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
        Schema::dropIfExists('bank_transactions');
    }
}
