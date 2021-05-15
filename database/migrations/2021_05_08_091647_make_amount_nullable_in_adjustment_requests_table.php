<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeAmountNullableInAdjustmentRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('adjustment_requests', function (Blueprint $table) {
            $table->decimal('amount', 16, 2)->default(0)->change();
            $table->boolean('is_done')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('adjustment_requests', function (Blueprint $table) {
            $table->dropColumn('is_done');
        });
    }
}
