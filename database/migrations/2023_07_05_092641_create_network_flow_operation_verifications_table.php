<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationVerificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_verifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->unsignedBigInteger('bank_transaction_id');
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_bank_verifications_nfo_id_foreign')->references('id')->on('network_flow_operations');
            $table->foreign('bank_transaction_id')->references('id')->on('bank_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_flow_operation_verifications');
    }
}
