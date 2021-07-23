<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddEmployeeIdToAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    { 

        Schema::table('agents', function (Blueprint $table) {
            $table->dropPrimary();
                // $table->dropForeign('agents_user_id_foreign');
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');

            $table->unsignedBigInteger('employee_id')->after('trucking_id')->nullable();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        });


        // Schema::table('agents', function (Blueprint $table) {
        //     $table->dropPrimary();

        //     $table->dropForeign('agents_user_id_foreign');
        //     $table->dropColumn('user_id');

        //     $table->id();
        //     $table->unsignedBigInteger('employee_id')->after('trucking_id')->nullable();
            
        //     $table->foreign('trucking_id')->references('id')->on('truckings')->onDelete('cascade');
        //     $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        // });


         // $table->dropForeign(['trucking_id']);
        // $table->dropPrimary();
        // $table->dropForeign('agents_user_id_foreign');
        // $table->dropForeign(['user_id']);
        // $table->dropColumn('user_id');
        // $table->dropPrimary(['trucking_id', 'user_id'], 'trucking_id_user_id_primary');

        // $table->dropForeign(['user_id']);
        // $table->dropColumn('user_id');


        // Schema::table('agents', function (Blueprint $table) {
        //     $table->dropPrimary(['trucking_id', 'user_id'], 'trucking_id_user_id_primary');
        //     $table->dropForeign(['user_id']);
        //     $table->dropColumn('user_id');

        //     $table->unsignedBigInteger('employee_id')->after('trucking_id')->nullable();

        //     $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
        // });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Schema::table('agents', function (Blueprint $table) {
        //     $table->unsignedBigInteger('user_id')->after('trucking_id')->nullable();
        //     $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

        //     $table->dropPrimary();
        //     $table->primary(['trucking_id', 'user_id'], 'trucking_id_user_id_primary');

        //     $table->dropForeign(['trucking_id']);
        //     $table->dropForeign(['employee_id']);
        //     $table->dropColumn('employee_id');
        // });

        Schema::table('agents', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->dropForeign(['employee_id']);
            $table->dropColumn('employee_id');
        });
    }
}
