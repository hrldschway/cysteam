<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMediaThumbnailToItemMediasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('item_medias', function (Blueprint $table) {
            $table->unsignedBigInteger('document_id')->after('id')->nullable();
            $table->longText('media_thumbnail')->after('media');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('item_medias', function (Blueprint $table) {
            $table->dropColumn('document_id');
            $table->dropColumn('media_thumbnail');
        });
    }
}
