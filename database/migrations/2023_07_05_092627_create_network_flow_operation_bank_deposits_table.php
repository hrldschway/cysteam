<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationBankDepositsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_bank_deposits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->date('date');
            $table->unsignedBigInteger('depositted_by');
            $table->text('bank_address')->nullable();
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_bank_deposits_nfo_id_foreign')->references('id')->on('network_flow_operations');
            $table->foreign('depositted_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_flow_operation_bank_deposits');
    }
}
