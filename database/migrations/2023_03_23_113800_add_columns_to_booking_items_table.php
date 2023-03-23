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
            $table->decimal('discount_value', 16, 2)->default(0)->after('price');
            $table->boolean('is_percentage')->default(0)->after('discount_value');
            $table->decimal('discount_amount', 16, 2)->default(0)->after('is_percentage');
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
            $table->dropColumn('discount_value', 'is_percentage', 'discount_amount');
        });
    }
}
