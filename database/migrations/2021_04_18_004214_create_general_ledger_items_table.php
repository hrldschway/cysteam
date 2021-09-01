<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGeneralLedgerItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('general_ledger_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('general_ledger_id');
            $table->unsignedBigInteger('chart_of_account_id');
            $table->decimal('debit')->default(0);
            $table->decimal('credit')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('general_ledger_items');
    }
}
