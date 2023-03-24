<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakeUserIdNullableToLoanPenaltiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_penalties', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->foreignId('amortization_schedule_id')->nullable()->after('loan_id');
            $table->boolean('is_automated')->default(false)->after('is_submitted');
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
            $table->foreignId('user_id')->nullable()->change();
            $table->dropColumn('is_automated', 'amortization_schedule_id');
        });
    }
}
