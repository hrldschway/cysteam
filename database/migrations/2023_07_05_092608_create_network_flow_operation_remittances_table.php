<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationRemittancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_remittances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->date('date');
            $table->unsignedBigInteger('remitted_to');
            $table->unsignedBigInteger('remitted_by');
            $table->string('payment_method');
            $table->decimal('amount', 12, 2);
            $table->text('bank_name');
            $table->text('check_number');
            $table->date('check_date');
            $table->text('reference_number');
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_remittances_nfo_id_foreign')->references('id')->on('network_flow_operations');
            $table->foreign('remitted_to')->references('id')->on('employees');
            $table->foreign('remitted_by')->references('id')->on('employees');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_flow_operation_remittances');
    }
}
