<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->foreignId('customer_id');
            $table->string('deliver_type')->nullable();
            $table->integer('deliver_id')->unsigned()->nullable();
            $table->foreignId('delivered_by');
            $table->decimal('amount', 16, 2);
            $table->string('address');
            $table->string('contact_number');
            $table->date('delivery_date_at');
            $table->tinyInteger('is_delivered')->default(0);
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('deliveries');
    }
}
