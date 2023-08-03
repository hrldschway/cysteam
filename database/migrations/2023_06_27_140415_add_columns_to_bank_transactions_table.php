<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToBankTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('source_id')->nullable()->after('bank_id');
            $table->string('source_type')->nullable()->after('source_id');
            $table->decimal('source_amount', 16, 2)->default(0)->after('source_type');
            $table->unsignedBigInteger('linked_by')->nullable()->after('source_amount');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropColumn('source_id', 'source_type', 'source_amount', 'linked_by');
        });
    }
}
