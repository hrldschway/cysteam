<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRejectedByColumnToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->unsignedBigInteger('approved_by')->nullable()->after('checkout_status');
            $table->unsignedBigInteger('rejected_by')->nullable()->after('approved_by');
            $table->text('rejection_reason')->nullable()->after('rejected_by');

            $table->foreign('approved_by')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('rejected_by')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['approved_by', 'rejected_by']);
            $table->dropColumn(['approved_by', 'rejected_by', 'rejection_reason']);
        });
    }
}
