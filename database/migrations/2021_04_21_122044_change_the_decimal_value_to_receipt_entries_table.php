<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeTheDecimalValueToReceiptEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipt_entries', function (Blueprint $table) {
            $table->decimal('received_quantity', 16, 4)->change();
            $table->decimal('balance', 16, 4)->change();
            $table->decimal('cost_per_unit', 16, 4)->change();
            $table->decimal('total_cost', 16, 4)->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipt_entries', function (Blueprint $table) {
            $table->decimal('received_quantity', 16, 2)->change();
            $table->decimal('balance', 16, 2)->change();
            $table->decimal('cost_per_unit', 16, 2)->change();
            $table->decimal('total_cost', 16, 2)->change();
        });
    }
}
