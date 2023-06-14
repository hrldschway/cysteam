<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecurringColumnsToManualJournalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manual_journals', function (Blueprint $table) {
            $table->string('template_name')->nullable()->after('memo');
            $table->string('type')->nullable()->after('template_name');
            $table->integer('days_in_advance')->nullable()->after('type');
            $table->string('interval')->nullable()->after('days_in_advance');
            $table->string('recurring_type')->nullable()->after('interval');
            $table->integer('recurring_day')->nullable()->after('recurring_type');
            $table->integer('recurring_month')->nullable()->after('recurring_day');
            $table->date('start_date')->nullable()->after('recurring_month');
            $table->date('end_date')->nullable()->after('start_date');
            $table->boolean('is_recurring')->default(0)->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manual_journals', function (Blueprint $table) {
            $table->dropColumn('template_name', 'type', 'days_in_advance', 'interval', 'recurring_type', 'recurring_day', 'recurring_month', 'start_date', 'end_date', 'is_recurring');
        });
    }
}
