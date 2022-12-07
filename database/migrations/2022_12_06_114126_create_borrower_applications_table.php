<?php

use App\Enums\BorrowerApplicationState;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBorrowerApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('borrower_applications', function (Blueprint $table) {
            $table->id();
			$table->unsignedBigInteger('borrower_id');
			$table->decimal('requested_amount', 16, 2)->nullable();
			$table->boolean('is_requirement_submitted')->default(0);
			$table->boolean('is_requirement_reviewed')->default(0);
			$table->boolean('is_recommended')->default(0);
			$table->text('recommendation_message')->nullable();
			$table->string('state')->default(BorrowerApplicationState::IN_PROGRESS);
			$table->decimal('approved_amount', 16, 2)->nullable();
			$table->date('released_date')->nullable();
			$table->date('received_date')->nullable();
            $table->timestamps();

            $table->foreign('borrower_id')->references('id')->on('borrowers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('borrower_applications');
    }
}
