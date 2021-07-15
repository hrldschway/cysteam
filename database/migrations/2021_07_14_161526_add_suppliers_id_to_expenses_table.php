<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSuppliersIdToExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->after('trucking_id')->nullable();

            $table->foreign('supplier_id')->references('id')->on('suppliers');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('contacts')->nullable()->change();
            $table->string('mode_of_payment')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropColumn('supplier_id');
        });

        Schema::table('suppliers', function (Blueprint $table) {
            $table->string('contacts')->nullable(false)->change();
            $table->string('mode_of_payment')->nullable(false)->change();
        });
    }
}
