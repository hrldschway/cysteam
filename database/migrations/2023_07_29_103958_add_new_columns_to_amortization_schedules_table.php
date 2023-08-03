<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToAmortizationSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('amortization_schedules', function (Blueprint $table) {
            $table->decimal('latest_principal', 16, 2)->default(0)->after('vat');
            $table->decimal('latest_interest', 16, 2)->default(0)->after('latest_principal');
            $table->decimal('latest_vat', 16, 2)->default(0)->after('latest_interest');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('amortization_schedules', function (Blueprint $table) {
            $table->dropColumn('latest_principal');
            $table->dropColumn('latest_interest');
            $table->dropColumn('latest_vat');
        });
    }
}
