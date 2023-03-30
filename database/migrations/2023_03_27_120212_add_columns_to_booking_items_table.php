<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToBookingItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('booking_items', function (Blueprint $table) {
            $table->decimal('discount', 16, 2)->default(0)->after('price');
            $table->boolean('is_discount_percentage')->default(0)->after('discount');
            $table->decimal('discount_rate', 16, 2)->default(0)->after('is_discount_percentage');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('booking_items', function (Blueprint $table) {
            $table->dropColumn('discount', 'is_discount_percentage', 'discount_rate');
        });
    }
}
