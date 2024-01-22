<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToDeductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('deductions', function (Blueprint $table) {
            $table->unsignedBigInteger('collection_transaction_id')->nullable()->after('customer_id');
            $table->unsignedBigInteger('deduction_type_id')->nullable()->after('collection_transaction_id');
            $table->string('deduction_type')->nullable()->change();
            $table->decimal('amount', 16, 2)->default(0)->change();

            $table->foreign('deduction_type_id')->references('id')->on('deduction_types')->onDelete('cascade');
            $table->foreign('collection_transaction_id')->references('id')->on('collection_transactions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('deductions', function (Blueprint $table) {
            $table->dropForeign(['collection_transaction_id']);
            $table->dropColumn('collection_transaction_id');
            $table->dropForeign(['deduction_type_id']);
            $table->dropColumn('deduction_type_id');
            $table->string('deduction_type')->nullable(false)->change();
            $table->decimal('amount', 16, 2)->change();
        });
    }
}
