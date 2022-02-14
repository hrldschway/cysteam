<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUserIdInNotServedItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		Schema::disableForeignKeyConstraints();

        Schema::table('not_served_items', function (Blueprint $table) {
            $table->bigInteger('user_id')->nullable()->unsigned()->change();
			$table->string('document_id')->nullable();
        });

		Schema::enableForeignKeyConstraints();
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('not_served_items', function (Blueprint $table) {
            $table->dropColumn('document_id');
        });
    }
}
