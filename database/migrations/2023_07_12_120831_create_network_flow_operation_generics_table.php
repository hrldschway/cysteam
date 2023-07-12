<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNetworkFlowOperationGenericsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('network_flow_operation_generics', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('network_flow_operation_id');
            $table->unsignedBigInteger('source_id');
            $table->string('source_type');
            $table->string('type');
            $table->date('date')->nullable();
            $table->timestamps();

            $table->foreign('network_flow_operation_id', 'nfo_generics_nfo_id_foreign')
                ->references('id')->on('network_flow_operations');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('network_flow_operation_generics');
    }
}
