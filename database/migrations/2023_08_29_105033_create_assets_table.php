<?php

use App\Enums\AssetStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssetsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->unsignedBigInteger('asset_category_id')->nullable();
            $table->unsignedBigInteger('asset_location_id')->nullable();
            $table->unsignedBigInteger('assign_to')->nullable();
            $table->date('purchase_date');
            $table->decimal('purchase_price', 16, 2)->default(0);
            $table->string('tag')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('model')->nullable();
            $table->string('status')->default(AssetStatus::ACTIVE);
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('asset_category_id')->references('id')->on('asset_categories')->onDelete('cascade');
            $table->foreign('asset_location_id')->references('id')->on('asset_locations')->onDelete('cascade');
            $table->foreign('assign_to')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assets');
    }
}
