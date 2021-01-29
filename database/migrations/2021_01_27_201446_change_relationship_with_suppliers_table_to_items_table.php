<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeRelationshipWithSuppliersTableToItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_supplier', function (Blueprint $table) {
            $table->dropForeign('medicine_supplier_medicine_id_foreign');
            $table->renameColumn('medicine_id', 'item_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('item_supplier', function (Blueprint $table) {
            $table->renameColumn('item_id', 'medicine_id');
        });
    }
}
