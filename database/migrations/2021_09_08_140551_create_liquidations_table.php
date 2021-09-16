<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLiquidationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('liquidations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('petty_cash_id');
            $table->string('series_id');
            $table->decimal('amount', 16, 2);
            $table->boolean('is_liquidated')->default(0);
            $table->timestamps();

            $table->foreign('petty_cash_id')->references('id')->on('petty_cashes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('liquidations');
    }
}
