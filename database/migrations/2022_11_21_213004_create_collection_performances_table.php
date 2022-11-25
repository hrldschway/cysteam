<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollectionPerformancesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('collection_performances', function (Blueprint $table) {
            $table->id();
			$table->date('date');
			$table->text('past_due_ids');
			$table->text('due_ids');
			$table->text('payment_ids');
			$table->text('due_in_seven_days_ids');
			$table->decimal('past_due', 16, 2);
			$table->decimal('due', 16, 2);
			$table->decimal('payment', 16, 2);
			$table->decimal('due_in_seven_days', 16, 2);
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
        Schema::dropIfExists('collection_performances');
    }
}
