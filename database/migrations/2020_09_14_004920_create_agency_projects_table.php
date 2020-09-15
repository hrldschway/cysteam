<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ProjectState;

class CreateAgencyProjectsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('agency_projects', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('agency_id');
            $table->string('name');
            $table->string('contact_person');
            $table->string('contact_number');
            $table->decimal('estimated_budget');
            $table->string('mode_of_payment')->nullable();
            $table->string('state')->default(ProjectState::DRAFT);
            $table->date('due_date');
            $table->timestamps();
            
            $table->foreign('agency_id')->references('id')->on('agencies')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('agency_projects');
    }
}
