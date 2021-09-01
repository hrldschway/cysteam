<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRemarksColumn extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bad_orders', function (Blueprint $table) {
            $table->text('remarks')->after('amount')->nullable();
        });

        Schema::table('refunds', function (Blueprint $table) {
            $table->text('remarks')->after('amount')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bad_orders', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });

        Schema::table('refunds', function (Blueprint $table) {
            $table->dropColumn('remarks');
        });
    }
}
