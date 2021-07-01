<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropSubinventoryTableToSubInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('sub_inventories', function (Blueprint $table) {
            Schema::dropIfExists('sub_inventories');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('sub_inventories', function (Blueprint $table) {
            Schema::create('sub_inventories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->timestamps();
            });
        });
    }
}
