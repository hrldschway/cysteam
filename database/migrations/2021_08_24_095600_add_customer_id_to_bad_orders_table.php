<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCustomerIdToBadOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bad_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('cart_item_id')->nullable()->change();
            $table->unsignedInteger('quantity')->nullable()->change();
            $table->decimal('amount')->nullable()->change();

            $table->unsignedBigInteger('customer_id')->after('id')->nullable();
            $table->date('date')->after('is_returned')->nullable();

            $table->foreign('customer_id')->references('id')->on('customers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bad_orders', function (Blueprint $table) {
            $table->unsignedBigInteger('cart_item_id')->nullable(false)->change();
            $table->unsignedInteger('quantity')->nullable(false)->change();
            $table->decimal('amount')->nullable(false)->change();

            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
            $table->dropColumn('date');
        });
    }
}
