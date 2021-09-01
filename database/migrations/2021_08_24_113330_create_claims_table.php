<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateClaimsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('claims', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('claim_type_id');
            $table->unsignedBigInteger('partner_id');
            $table->string('partner_type');
            $table->decimal('amount', 16, 2);
            $table->boolean('is_submitted')->default(0);
            $table->timestamps();

            $table->foreign('claim_type_id')->references('id')->on('claim_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('claims');
    }
}
