<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class RemoveLoanDisclosuresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loan_disclosures', function (Blueprint $table) {
            $table->dropForeign('loan_disclosures_loan_id_foreign');
            $table->dropForeign('loan_disclosures_user_id_foreign');
            $table->dropColumn('loan_id', 'user_id', 'net_proceeds', 'received_by');
        });
        Schema::dropIfExists('loan_disclosures');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('loan_disclosures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('loan_id');
            $table->foreignId('user_id');
            $table->decimal('net_proceeds', 16, 2);
            $table->string('received_by');
            $table->timestamps();

            $table->foreign('loan_id')->references('id')->on('loans');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }
}
