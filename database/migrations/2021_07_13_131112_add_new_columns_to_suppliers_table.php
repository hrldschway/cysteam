<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToSuppliersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->boolean('is_principal')->default(false)->after('terms');
            $table->decimal('withholding_tax', 16, 2)->default(0)->after('is_principal');
            $table->string('vat_type')->nullable()->after('withholding_tax');
            $table->boolean('is_vatable')->default(false)->after('vat_type');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn('is_principal');
            $table->dropColumn('withholding_tax');
            $table->dropColumn('vat_type');
            $table->dropColumn('is_vatable');
        });
    }
}
