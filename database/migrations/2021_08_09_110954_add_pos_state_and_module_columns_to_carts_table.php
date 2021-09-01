<?php

use App\Enums\CartModule;
use App\Enums\PosState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPosStateAndModuleColumnsToCartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->string('pos_state')->default(PosState::VALIDATION)->after('trucking_state');
            $table->string('module')->default(CartModule::BOOKING)->after('pos_state');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('carts', function (Blueprint $table) {
            $table->dropColumn('pos_state', 'module');
        });
    }
}
