<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateRemarksColumnToPayableTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->date('due_date_at')->nullable()->change();
            $table->text('remarks')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('payable_transactions', function (Blueprint $table) {
            $table->date('due_date_at')->nullable(false)->change();
            $table->text('remarks')->nullable(false)->change();
        });
    }
}
