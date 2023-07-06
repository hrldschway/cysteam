<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToNetworkFlowOperationCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('network_flow_operation_collections', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->change();
            $table->decimal('amount', 16, 2)->default(0)->after('payment_method');
            $table->string('bank_name')->nullable()->after('amount');
            $table->string('check_number')->nullable()->after('bank_name');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('network_flow_operation_collections', function (Blueprint $table) {
            $table->dropColumn('amount', 'bank_name', 'check_number');
            $table->string('payment_method')->nullable(false)->change();
        });
    }
}
