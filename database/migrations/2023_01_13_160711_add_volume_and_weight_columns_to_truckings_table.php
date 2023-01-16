<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVolumeAndWeightColumnsToTruckingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('truckings', function (Blueprint $table) {
            $table->decimal('volume', 16, 2)->nullable()->after('generated_ending');
            $table->decimal('weight', 16, 2)->nullable()->after('volume');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('truckings', function (Blueprint $table) {
            $table->dropColumn('volume', 'weight');
        });
    }
}
