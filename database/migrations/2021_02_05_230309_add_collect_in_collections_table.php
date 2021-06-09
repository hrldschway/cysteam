<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCollectInCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->unsignedBigInteger('collect_id')->nullable()->after('customer_id');
            $table->string('collect_type')->nullable()->after('collect_id');
            $table->boolean('is_paid')->default(0)->after('collect_type');

            $table->dropColumn('amount');
            $table->dropColumn('amount_to_words');
            $table->dropColumn('business_style');
            $table->dropColumn('payment_for');
            $table->dropColumn('is_full');
            $table->dropColumn('is_payment');
            $table->dropColumn('bank');
            $table->dropColumn('check_number');
            $table->dropColumn('date');

            $table->dropForeign('collections_user_id_foreign');
            $table->dropColumn('user_id');

            $table->dropForeign('collections_cart_id_foreign');
            $table->dropColumn('cart_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collections', function (Blueprint $table) {
            $table->dropColumn('collect_id');
            $table->dropColumn('collect_type');
            $table->dropColumn('is_paid');

            $table->decimal('amount');
            $table->string('amount_to_words');
            $table->string('business_style');
            $table->string('payment_for');
            $table->boolean('is_full')->default(0);
            $table->boolean('is_payment')->default(0);
            $table->string('bank');
            $table->string('check_number');
            $table->date('date')->nullable();
            $table->unsignedBigInteger('cart_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
        });
    }
}
