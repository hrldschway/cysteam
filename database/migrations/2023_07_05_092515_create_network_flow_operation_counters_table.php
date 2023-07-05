<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationCountersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_counters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->date('date');
            $table->string('office')->nullable();
            $table->unsignedBigInteger('employee_id');
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_counters_nfo_id_foreign')->references('id')->on('network_flow_operations');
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
        Schema::dropIfExists('network_flow_operation_counters');
    }
}
