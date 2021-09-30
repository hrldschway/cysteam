<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateDebitAndCreditColumnsScaleToGeneralInventoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('general_inventories', function (Blueprint $table) {
            $table->decimal('debit', 16, 3)->change();
            $table->decimal('credit', 16, 3)->change();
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
            $table->decimal('debit', 16, 2)->change();
            $table->decimal('credit', 16, 2)->change();
        });
    }
}
