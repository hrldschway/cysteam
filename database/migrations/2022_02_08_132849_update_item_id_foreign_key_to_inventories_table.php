<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateItemIdForeignKeyToInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex('inventories_medicine_id_foreign');
            $table->foreign('item_id')->references('id')->on('items')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->index('item_id', 'inventories_medicine_id_foreign');
            $table->dropForeign('inventories_item_id_foreign');
        });
    }
}
