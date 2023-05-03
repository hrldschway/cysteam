<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSyncFirestoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
	{
		Schema::create('sync_firestores', function (Blueprint $table) {
			$table->id();
			$table->unsignedBigInteger('source_id');
			$table->string('source_type');
			$table->string('event');
			$table->boolean('is_sync');
			$table->timestamps();
		});
	}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sync_firestores');
    }
}
