<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollateralsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('collaterals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('collateral_type_id');
            $table->unsignedBigInteger('borrower_id');
            $table->string('product_name');
            $table->decimal('value', 16, 4);
            $table->string('serial_number')->nullable();
            $table->string('model_name')->nullable();
            $table->string('model_number')->nullable();
            $table->date('manufactured_date')->nullable();
            $table->string('condition')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('collateral_type_id')->references('id')->on('collateral_types')->onDelete('cascade');
            $table->foreign('borrower_id')->references('id')->on('borrowers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('collaterals');
    }
}
