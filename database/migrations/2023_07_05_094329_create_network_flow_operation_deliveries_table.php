<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationDeliveriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->date('date');
            $table->string('received_by')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('driver')->nullable();
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_bank_deliveries_nfo_id_foreign')->references('id')->on('network_flow_operations');
            $table->foreign('employee_id')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_flow_operation_deliveries');
    }
}
