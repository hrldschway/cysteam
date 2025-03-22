<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDescriptionColumnInSavingsTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
			$table->decimal('amount', 16, 6)->change();
            $table->decimal('previous_balance', 16, 6)->default(0)->after('amount');
			$table->decimal('new_balance', 16, 6)->default(0)->after('previous_balance');
			$table->string('description')->nullable()->after('new_balance');
			$table->string('reference_number')->nullable()->after('transaction_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('savings_transactions', function (Blueprint $table) {
            $table->decimal('amount', 16, 2)->change();
			$table->dropColumn('previous_balance');	
			$table->dropColumn('new_balance');
			$table->dropColumn('description');
			$table->dropColumn('reference_number');
        });
    }
}
