<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProjectedInventoryWithdrawalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projected_inventory_withdrawals', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->decimal('value', 16, 2);
            $table->date('date');
			$table->date('claimed_date')->nullable();
            $table->boolean('is_confirmed')->default(true);
			$table->boolean('is_claimed')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projected_inventory_withdrawals');
    }
}
