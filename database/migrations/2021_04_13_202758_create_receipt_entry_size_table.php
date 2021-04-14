<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReceiptEntrySizeTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('receipt_entry_size', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('receipt_entry_id');
            $table->unsignedBigInteger('size_id');
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();

            $table->foreign('receipt_entry_id')->references('id')
                ->on('receipt_entries')->onDelete('cascade');
            $table->foreign('size_id')->references('id')->on('sizes')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('receipt_entry_size');
    }
}
