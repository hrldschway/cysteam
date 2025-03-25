<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsCanceledToLoanPenaltiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_penalties', function (Blueprint $table) {
            $table->boolean('is_canceled')->default(false)->after('user_id');
            $table->text('cancellation_reason')->nullable()->after('is_canceled');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loan_penalties', function (Blueprint $table) {
            $table->dropColumn('is_canceled');
            $table->dropColumn('cancellation_reason');
        });
    }
}
