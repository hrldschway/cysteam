<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class CreateInventoryTransactionsTable extends Migration
{
  /**
   * Run the migrations.
   *
   * @return void
   */
  public function up()
  {
    Schema::create('inventory_transactions', function (Blueprint $table) {
      $table->id();
      $table->foreignId('user_id');
      $table->foreignId('item_id');
      $table->string('source_type');
      $table->foreignId('source_id');
      $table->string('transaction_code');
      $table->string('reference_number');
      $table->text('remarks')->nullable();
      $table->decimal('stock_on_hand', 16, 2)->nullable();
      $table->decimal('debit', 16, 3)->nullable();
      $table->decimal('credit', 16, 3)->nullable();
      $table->date('date')->default(Carbon::now()->format('Y-m-d'));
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
    Schema::dropIfExists('inventory_transactions');
  }
}
