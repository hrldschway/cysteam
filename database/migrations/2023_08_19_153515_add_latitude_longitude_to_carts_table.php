<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddLatitudeLongitudeToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            Schema::table('carts', function (Blueprint $table) {
				$table->string('latitude')->nullable();
				$table->string('longitude')->nullable();
			});
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            Schema::table('carts', function (Blueprint $table) {
				$table->dropColumn('latitude');
				$table->dropColumn('longitude');
			});
        });
    }
}
