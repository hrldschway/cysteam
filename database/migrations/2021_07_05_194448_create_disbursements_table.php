<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDisbursementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('disbursements', function (Blueprint $table) {
                    $table->id();
            $table->string('partner_type');
            $table->unsignedBigInteger('partner_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('payable_transaction_id');
            $table->string('particulars');
            $table->decimal('amount', 16, 2);
            $table->string('transaction');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('payable_transaction_id')->references('id')->on('payable_transactions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('disbursements');
    }
}
