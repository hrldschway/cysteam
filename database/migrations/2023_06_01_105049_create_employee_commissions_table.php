<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmployeeCommissionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('employee_commissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('source_id');
            $table->string('source_type');
            $table->decimal('percentage', 5, 2);
            $table->decimal('target_amount', 16, 2)->default(0);
            $table->decimal('actual_amount', 16, 2)->default(0);
            $table->decimal('commission_amount', 16, 2)->default(0);
            $table->date('month');
            $table->boolean('is_locked')->default(0);
            $table->boolean('is_closed')->default(0);
            $table->boolean('is_released')->default(0);
            $table->timestamps();
            $table->softDeletes();
            
            $table->foreign('created_by')->references('id')->on('users')->onDelete('cascade');
            $table->index(['source_id', 'source_type']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('employee_commissions');
    }
}
