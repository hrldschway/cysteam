<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePettyCashDisbursementsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('petty_cash_disbursements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('petty_cash_id');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('account_title_id');
            $table->string('reference')->nullable();
            $table->string('particulars')->nullable();
            $table->decimal('amount', 16, 2);
            $table->string('series_id')->nullable();
            $table->boolean('is_liquidated')->default(0);
            $table->timestamps();

            $table->foreign('petty_cash_id')->references('id')->on('petty_cashes')->onDelete('cascade');
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
            $table->foreign('account_title_id')->references('id')->on('account_titles')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('petty_cash_disbursements');
    }
}
