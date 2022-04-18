<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropColumnIsBasedOnSalaryToEmployeeBenefitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_benefits', function (Blueprint $table) {
            $table->dropColumn('is_based_on_salary');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_benefits', function (Blueprint $table) {
            $table->boolean('is_based_on_salary')->after('employer_share_amount')->default(0);
        });
    }
}
