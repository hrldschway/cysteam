<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveColumnsInItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropColumn('generic_name');
            $table->dropColumn('effects');
            $table->dropColumn('is_prescribed');
            $table->renameColumn('item_price', 'price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->string('generic_name')->after('name');
            $table->string('effects')->nullable();
            $table->tinyInteger('is_prescribed')->default(0);
            $table->renameColumn('price', 'item_price');
        });
    }
}
