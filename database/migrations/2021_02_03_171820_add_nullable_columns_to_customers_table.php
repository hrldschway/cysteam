<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNullableColumnsToCustomersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->text('company')->nullable()->after('personnel_name')->change();
            $table->string('contact_number')->nullable()->after('address')->change();
            $table->string('tin')->nullable()->after('email')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->string('company')->nullable(false)->after('personnel_name')->change();
            $table->string('contact_number')->nullable(false)->after('address')->change();
            $table->string('tin')->nullable(false)->after('email')->change();
            
        });
    }
}
