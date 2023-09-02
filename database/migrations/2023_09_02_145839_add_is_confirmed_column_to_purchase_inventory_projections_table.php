<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsConfirmedColumnToPurchaseInventoryProjectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_inventory_projections', function (Blueprint $table) {
            $table->boolean('is_confirmed')->default(0)->after('value');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_inventory_projections', function (Blueprint $table) {
            $table->dropColumn('is_confirmed');
            $table->dropSoftDeletes();
        });
    }
}
