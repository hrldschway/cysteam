<?php

use App\Enums\AccountType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePayablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('payables', function (Blueprint $table) {
            $table->dropMorphs('payable');
            $table->dropColumn('due_date_at');
            $table->dropColumn('account_type');

            $table->after('id', function ($table) {
                $table->string('partner_type');
                $table->unsignedBigInteger('partner_id');
                $table->decimal('balance', 16, 2);
                $table->decimal('last_payment', 16, 2);
                $table->date('last_payment_at')->nullable();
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
        Schema::table('payables', function (Blueprint $table) {
            $table->dropColumn('partner_type');
            $table->dropColumn('partner_id');
            $table->dropColumn('balance');
            $table->dropColumn('last_payment');
            $table->dropColumn('last_payment_at');


            $table->after('id', function ($table) {
                $table->morphs('payable');
                $table->date('due_date_at')->nullable();
                $table->string('account_type')->default(AccountType::EXPENSES());
            });
        });
    }
}
