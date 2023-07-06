<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateBankColumnsToNetworkFlowOperationRemittancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('network_flow_operation_remittances', function (Blueprint $table) {
            $table->string('bank_name')->nullable()->change();
            $table->string('check_number')->nullable()->change();
            $table->date('check_date')->nullable()->change();
            $table->string('reference_number')->nullable()->change();
            $table->decimal('amount', 16, 2)->default(0)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('network_flow_operation_remittances', function (Blueprint $table) {
            $table->text('bank_name')->nullable(false)->change();
            $table->text('check_number')->nullable(false)->change();
            $table->date('check_date')->nullable(false)->change();
            $table->text('reference_number')->nullable(false)->change();
            $table->decimal('amount', 12, 2)->change();
        });
    }
}
