<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveProjectActivityColumnToAgencyProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agency_projects', function (Blueprint $table) {
            $table->dropColumn('project_activity');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('agency_projects', function (Blueprint $table) {
            $table->text('project_activity')->nullable()->after('mode_of_payment');
        });
    }
}
