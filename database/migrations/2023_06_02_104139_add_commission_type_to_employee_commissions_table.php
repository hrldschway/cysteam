<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCommissionTypeToEmployeeCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('employee_commissions', function (Blueprint $table) {
            $table->string('commission_type')->after('source_type');
            $table->text('description')->after('commission_type');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('employee_commissions', function (Blueprint $table) {
            $table->dropColumn('commission_type', 'description');
        });
    }
}
