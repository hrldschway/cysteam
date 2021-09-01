<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBookingCartAttributesToBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->after('salesman_id', function ($table) {
                $table->string('dr_number')->nullable();
                $table->string('si_number')->nullable();
                $table->date('due_date_at')->nullable();
                $table->text('description')->nullable();
            });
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
            $table->dropColumn('dr_number');
            $table->dropColumn('si_number');
            $table->dropColumn('due_date_at');
            $table->dropColumn('description');
        });
    }
}
