<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDimensionAndWeightColumnsToItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('items', function (Blueprint $table) {
            $table->decimal('width', 16,2)->nullable()->after('description');
			$table->decimal('height', 16,2)->nullable()->after('width');
            $table->decimal('length', 16,2)->nullable()->after('height');
			$table->decimal('weight', 16,2)->nullable()->after('length');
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
            $table->dropColumn('width', 'height', 'length', 'weight');
        });
    }
}
