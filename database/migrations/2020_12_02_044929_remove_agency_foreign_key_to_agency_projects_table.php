<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveAgencyForeignKeyToAgencyProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('agency_projects', function (Blueprint $table) {
            $table->dropForeign(['agency_id']);
            $table->dropColumn('agency_id');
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
            $table->unsignedBigInteger('agency_id')->nullable()->after('id');
            $table->foreign('agency_id')->references('id')->on('agencies')->onDelete('cascade');
        });
    }
}
