<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateCollectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        Schema::table('collections', function (Blueprint $table) {
            // Todo: after ma ng migration na ito, need move yung customer_id sa collections table
            $table->dropForeign(['customer_id']);
            $table->dropColumn('customer_id');
        });
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        Schema::rename('collections', 'collection_transactions');

        Schema::table('collection_transactions', function (Blueprint $table) {
            // Todo: after ma ng migration na ito, need move yung customer_id sa collections table
            $table->dropColumn('is_paid');

            $table->renameColumn('collect_id', 'source_id');
            $table->renameColumn('collect_type', 'source_type');

            $table->string('type')->after('due_date_at');
            $table->decimal('amount', 16, 2)->after('type')->default(0);
            $table->decimal('balance', 16, 2)->after('amount')->default(0);
            $table->unsignedBigInteger('reference_id')->after('amount')->nullable();

            $table->foreign('reference_id')->references('id')->on('collection_transactions');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('collection_transactions', function (Blueprint $table) {
            $table->boolean('is_paid')->default(0);

            $table->dropForeign(['reference_id']);
            $table->dropColumn('reference_id');

            $table->renameColumn('source_id', 'collect_id');
            $table->renameColumn('source_type', 'collect_type');
            $table->dropColumn('type');
            $table->dropColumn('amount');
            $table->dropColumn('balance', 16, 2)->default(0);
        });

        DB::statement('SET FOREIGN_KEY_CHECKS = 0');
        Schema::dropIfExists('collections');
        DB::statement('SET FOREIGN_KEY_CHECKS = 1');

        Schema::rename('collection_transactions', 'collections');
    }
}
