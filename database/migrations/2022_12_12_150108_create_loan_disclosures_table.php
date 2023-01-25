<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoanDisclosuresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loan_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id');
            $table->decimal('net_proceeds', 16,2);
            $table->foreignId('user_id');
            $table->string('received_by');
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('loans');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('loan_disclosures');
    }
}
