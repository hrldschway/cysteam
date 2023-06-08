<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateManualJournalEntriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('manual_journal_entries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('manual_journal_id');
            $table->unsignedBigInteger('chart_of_account_id');
            $table->unsignedBigInteger('partner_id');
            $table->string('partner_type');
            $table->decimal('debit', 16, 2)->default(0);
            $table->decimal('credit', 16, 2)->default(0);
            $table->text('description');
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('manual_journal_id')->references('id')->on('manual_journals')->onDelete('cascade');
            $table->foreign('chart_of_account_id')->references('id')->on('manual_journal_entries')->onDelete('cascade');
            $table->index(['partner_id', 'partner_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('manual_journal_entries');
    }
}
