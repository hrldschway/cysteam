<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCashflowTemplatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cashflow_templates', function (Blueprint $table) {
            $table->id();
            $table->string('description');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->decimal('beginning_balance', 16, 2)->default(0);
            $table->decimal('projected_sales', 16, 2)->default(0);
            $table->decimal('projected_expenses', 16, 2)->default(0);
            $table->boolean('has_carts')->default(0);
            $table->boolean('has_account_receivables')->default(0);
            $table->boolean('has_collection_transactions')->default(0);
            $table->boolean('has_advance_cash_in_projections')->default(0);
            $table->boolean('has_expenses')->default(0);
            $table->boolean('has_purchase_orders')->default(0);
            $table->boolean('has_bad_orders')->default(0);
            $table->boolean('has_sales_returns')->default(0);
            $table->boolean('has_inventory_withdrawals')->default(0);
            $table->boolean('has_payable_transactions')->default(0);
            $table->boolean('has_released_loans')->default(0);
            $table->boolean('has_for_release_loans')->default(0);
            $table->boolean('has_advance_cash_out_projections')->default(0);
            $table->boolean('has_projected_sales_depleted_inventory')->default(0);
            $table->integer('days_for_projected_sales')->default(0);
            $table->boolean('has_projected_inventory_withdrawal_credit_memo')->default(0);
            $table->boolean('has_projected_inventory_withdrawal')->default(0);
            $table->boolean('has_inventory')->default(0);
            $table->boolean('has_projected_inventory_purchases')->default(0);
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
        Schema::dropIfExists('cashflow_templates');
    }
}
