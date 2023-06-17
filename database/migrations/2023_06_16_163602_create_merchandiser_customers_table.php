<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchandiserCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchandiser_customers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchandiser_id');
            $table->unsignedBigInteger('customer_id');
            $table->date('last_visit_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('merchandiser_id')->references('id')->on('merchandisers')->onDelete('cascade');
            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchandiser_customers');
    }
}
