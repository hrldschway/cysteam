<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToAdjustmentRequestItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('adjustment_request_items', function (Blueprint $table) {
            $table->after('description', function ($table) {
                $table->string('adjustment_state')->nullable();
                $table->boolean('is_returned')->default(0);
                $table->decimal('amount_difference', 16, 2)->default(0);
            });
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('adjustment_request_items', function (Blueprint $table) {
            $table->dropColumn('adjustment_state');
            $table->dropColumn('is_returned');
            $table->dropColumn('amount_difference');
        });
    }
}
