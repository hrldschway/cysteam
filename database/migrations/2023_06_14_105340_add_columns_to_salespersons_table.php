<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToSalespersonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('salespersons', function (Blueprint $table) {
            $table->boolean('is_salesperson_customers')->default(0)->after('description');
            $table->boolean('is_salesperson_items')->default(0)->after('is_salesperson_customers');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('salespersons', function (Blueprint $table) {
            $table->dropColumn('is_salesperson_customers', 'is_salesperson_items');
        });
    }
}
