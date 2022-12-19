<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToLoansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->decimal('total_interest', 16,2)->default(0)->after('amount');
			$table->decimal('total_vat', 16,2)->default(0)->after('total_interest');
			$table->decimal('total_amount', 16,2)->default(0)->after('total_vat');
			$table->string('terms_type')->after('total_amount');
			$table->decimal('terms', 16,2)->default(0)->after('terms_type');
			$table->string('repayment_frequency')->after('terms');
			$table->decimal('number_of_repayments', 16,2)->default(0)->after('repayment_frequency');
			$table->boolean('confirmed_amortization')->default(false)->default(false)->after('number_of_repayments');
			$table->decimal('balance', 16,2)->default(0)->after('confirmed_amortization');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loans', function (Blueprint $table) {
            $table->dropColumn('total_interest', 'total_vat', 'total_amount', 'terms_type', 'terms', 'repayment_frequency', 'number_of_repayments', 'confirmed_amortization');
        });
    }
}
