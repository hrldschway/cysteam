<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnsToBankTransactionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bank_transactions', function (Blueprint $table) {
            $table->dropColumn('source_id', 'source_type', 'linked_by');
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
            $table->unsignedBigInteger('source_id')->nullable()->after('bank_id');
            $table->string('source_type')->nullable()->after('source_id');
            $table->unsignedBigInteger('linked_by')->nullable()->after('source_type');
        });
    }
}
