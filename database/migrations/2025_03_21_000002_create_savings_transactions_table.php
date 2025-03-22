<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->bigIncrements('id');
			$table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('savings_accounts_id');
            $table->enum('transaction_type', ['deposit', 'withdrawal', 'interest']);
            $table->decimal('amount', 16, 2);
            $table->dateTime('transaction_date')->useCurrent();
            
			$table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->foreign('savings_accounts_id')
                  ->references('id')
                  ->on('savings_accounts')
                  ->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('savings_transactions');
    }
};
