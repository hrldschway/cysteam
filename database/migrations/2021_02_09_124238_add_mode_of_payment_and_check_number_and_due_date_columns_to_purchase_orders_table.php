<?php

use App\Enums\PurchaseOrderModeOfPayment;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddModeOfPaymentAndCheckNumberAndDueDateColumnsToPurchaseOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->string('terms')->nullable()->after('state');
            $table->string('mode_of_payment')->default(PurchaseOrderModeOfPayment::CASH())->after('terms');
            $table->string('bank')->nullable()->after('mode_of_payment');
            $table->string('check_number')->nullable()->after('bank');
            $table->date('due_date_at')->nullable()->after('check_number');
            $table->tinyInteger('is_paid')->default(0)->after('due_date_at');
            $table->date('expected_delivery_at')->nullable()->after('is_paid');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropColumn('terms');
            $table->dropColumn('mode_of_payment');
            $table->dropColumn('bank');
            $table->dropColumn('check_number');
            $table->dropColumn('due_date_at');
            $table->dropColumn('is_paid');
            $table->dropColumn('expected_delivery_at');
        });
    }
}
