<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MakePartnerAndDescriptionNullableToManualJournalEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('manual_journal_entries', function (Blueprint $table) {
            $table->unsignedBigInteger('partner_id')->nullable()->change();
            $table->string('partner_type')->nullable()->change();
            $table->string('description')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('manual_journal_entries', function (Blueprint $table) {
            $table->unsignedBigInteger('partner_id')->nullable(false)->change();
            $table->string('partner_type')->nullable(false)->change();
            $table->text('description')->nullable(false)->change();
        });
    }
}
