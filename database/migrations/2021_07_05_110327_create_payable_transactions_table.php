<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayableTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payable_transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payable_id');
            $table->string('source_type');
            $table->unsignedBigInteger('source_id');
            $table->date('due_date_at');
            $table->decimal('amount', 16, 2);
            $table->decimal('balance', 16, 2);
            $table->text('remarks');
            $table->timestamps();

            $table->foreign('payable_id')->references('id')->on('payables')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payable_transactions');
    }
}
