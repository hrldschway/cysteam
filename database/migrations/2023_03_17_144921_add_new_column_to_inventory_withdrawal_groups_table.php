<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnToInventoryWithdrawalGroupsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventory_withdrawal_groups', function (Blueprint $table) {
            $table->decimal('total_amount', 16,2)->nullable()->after('name');
			$table->decimal('total_sales', 16,2)->nullable()->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventory_withdrawal_groups', function (Blueprint $table) {
            $table->dropColumn('total_amount', 'total_sales');
        });
    }
}
