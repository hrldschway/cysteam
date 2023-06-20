<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsLockedColumnToManualJournalsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manual_journals', function (Blueprint $table) {
            $table->boolean('is_locked')->default(0)->after('is_recurring');
            $table->string('memo')->nullable()->change();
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
            $table->dropColumn('is_locked');
            $table->text('memo')->nullable(false)->change();
        });
    }
}
