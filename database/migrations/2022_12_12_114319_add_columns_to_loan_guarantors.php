<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToLoanGuarantors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_guarantors', function (Blueprint $table) {
            $table->string('relationship')->after('email');
            $table->string('guarantor_employer')->after('relationship')->nullable();
            $table->string('guarantor_employer_number')->after('guarantor_employer')->nullable();
            $table->string('form_of_guarantee')->after('guarantor_employer_number');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loan_guarantors', function (Blueprint $table) {
            $table->dropColumn('relationship', 'guarantor_employer', 'guarantor_employer_number', 'form_of_guarantee');
        });
    }
}
