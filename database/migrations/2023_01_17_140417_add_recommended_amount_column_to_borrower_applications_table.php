<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRecommendedAmountColumnToBorrowerApplicationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('borrower_applications', function (Blueprint $table) {
            $table->decimal('recommended_amount', 16, 2)->nullable()->after('is_recommended');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('borrower_applications', function (Blueprint $table) {
            $table->dropColumn('recommended_amount');
        });
    }
}
