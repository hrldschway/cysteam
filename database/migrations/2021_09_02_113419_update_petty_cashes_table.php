<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePettyCashesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('petty_cashes', function (Blueprint $table) {
            $table->dropColumn([
                'budget_amount',
                'description',
                'mode_of_payment',
                'bank_name',
                'check_number',
                'is_finished'
            ]);

            $table->after('employee_id', function ($table) {
                $table->decimal('amount', 16, 2);
                $table->string('purpose');
                $table->text('remarks')->nullable();
                $table->boolean('is_submitted')->default(0);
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
        Schema::table('petty_cashes', function (Blueprint $table) {
            $table->dropColumn([
                'amount',
                'purpose',
                'remarks',
                'is_submitted'
            ]);

            $table->after('employee_id', function ($table) {
                $table->decimal('budget_amount', 16, 2);
                $table->string('description');
                $table->string('mode_of_payment')->nullable();
                $table->string('bank_name')->nullable();
                $table->string('check_number')->nullable();
                $table->boolean('is_finished')->default(0);
            });
        });
    }
}
