<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropAgentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('agents');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('agents', function (Blueprint $table) {
            $table->unsignedBigInteger('trucking_id');
            $table->unsignedBigInteger('user_id');
            $table->string('job_description')->nullable();
            $table->timestamps();

            $table->primary(['trucking_id', 'user_id'], 'trucking_id_user_id_primary');
            $table->foreign('trucking_id')->references('id')->on('truckings')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
}
