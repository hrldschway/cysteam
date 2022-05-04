 <?php

    use Illuminate\Database\Migrations\Migration;
    use Illuminate\Database\Schema\Blueprint;
    use Illuminate\Support\Facades\Schema;

    class RemovePayslipIdColumnToCashAdvanceTransactionsTable extends Migration
    {
        /**
         * Run the migrations.
         *
         * @return void
         */
        public function up()
        {
            Schema::table('cash_advance_transactions', function (Blueprint $table) {
                $table->dropForeign('cash_advance_transactions_payslip_id_foreign');
                $table->dropColumn('payslip_id');
            });
        }

        /**
         * Reverse the migrations.
         *
         * @return void
         */
        public function down()
        {
            Schema::table('cash_advance_transactions', function (Blueprint $table) {
                $table->foreignId('payslip_id')->nullable()->after('cash_advance_id');
                $table->foreign('payslip_id')->references('id')->on('payslips');
            });
        }
    }
