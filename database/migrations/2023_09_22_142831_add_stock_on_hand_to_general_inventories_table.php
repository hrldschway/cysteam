<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStockOnHandToGeneralInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('general_inventories', function (Blueprint $table) {
            $table->decimal('stock_on_hand', 16, 2)->nullable()->after('remarks');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('general_inventories', function (Blueprint $table) {
            $table->dropColumn('stock_on_hand');
        });
    }
}
