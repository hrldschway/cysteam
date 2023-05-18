<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToExpenseDistributionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expense_distributions', function (Blueprint $table) {
            $table->string('description')->nullable()->after('particulars');
            $table->decimal('quantity', 8, 4)->default(0)->after('description');
            $table->decimal('unit_price', 16, 2)->default(0)->after('quantity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('expense_distributions', function (Blueprint $table) {
            $table->dropColumn('description', 'quantity', 'unit_price');
        });
    }
}
