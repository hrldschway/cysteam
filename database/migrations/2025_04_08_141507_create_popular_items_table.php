<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreatePopularItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('popular_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('item_id');
            $table->decimal('last_day_sold_quantity', 10, 3)->default(0);
            $table->timestamps();

            $table->foreign('item_id')
                ->references('id')->on('items')
                ->onDelete('cascade');
        });

        DB::table('popular_items')->insertUsing([
            'item_id',
            'created_at',
            'updated_at',
        ], DB::table('items')
            ->selectRaw("
                id as item_id,
                created_at,
                created_at as updated_at
            ")
            ->whereNull('deleted_at')
        );
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('popular_items');
    }
}
