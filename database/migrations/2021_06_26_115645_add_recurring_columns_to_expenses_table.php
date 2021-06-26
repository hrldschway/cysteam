<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecurringColumnsToExpensesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->after('tin_number', function ($table) {
                $table->boolean('is_recurring')->default(0);
                $table->string('recurring_date')->nullable();
                $table->date('recurring_end_at')->nullable();
                $table->unsignedBigInteger('expense_id')->nullable();

                $table->foreign('expense_id')->references('id')->on('expenses')->onDelete('cascade');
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
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropColumn('is_recurring');
            $table->dropColumn('recurring_date');
            $table->dropColumn('recurring_end_at');
            $table->dropForeign(['expense_id']);
            $table->dropColumn('expense_id');
        });
    }
}