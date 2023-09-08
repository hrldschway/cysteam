<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRedeeemedRewardsColumnToReceiptsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->decimal('redeemed_reward_points', 16, 2)->default(0)->after('points');
            $table->decimal('redeemed_reward_point_amount', 16, 2)->default(0)->after('redeemed_reward_points');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('receipts', function (Blueprint $table) {
            $table->dropColumn('redeemed_reward_points', 'redeemed_reward_point_amount');
        });
    }
}
