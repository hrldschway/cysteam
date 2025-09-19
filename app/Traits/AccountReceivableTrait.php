<?php

namespace App\Traits;

use App\Enums\ChargeType;
use App\Enums\CollectionTransactionType;
use App\Enums\LoanState;
use App\Enums\PaymentAmountType;
use App\Models\AmortizationSchedule;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\LoanPenalty;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

trait AccountReceivableTrait
{
	public function accountReceivablesOverview($search = null, $perPage = null, $page = null, $customerGroup = null)
	{
		$results = DB::table(function ($query) use ($search, $customerGroup) {
			$query->select(
				'customers.id',
				'customers.name',
				'municipalities.name as municipality',
				'barangays.name as barangay',
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.amount) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collections.customer_id = customers.id AND collection_transactions.type=\'add\' AND collection_transactions.deleted_at IS NULL),0),0)) AS total'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collections.customer_id = customers.id AND collection_transactions.type=\'add\' AND collection_transactions.deleted_at IS NULL),0),0)) AS balance'),
				'collections.last_payment',
				'collections.last_payment_at',
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATEDIFF(NOW(), collection_transactions.due_date_at) = 0),0),0)) AS ar_current'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) BETWEEN 1 AND 15),0),0)) AS ar_1_15_days'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) BETWEEN 16 AND 30),0),0)) AS ar_16_30_days'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) BETWEEN 31 AND 45),0),0)) AS ar_31_45_days'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) BETWEEN 46 AND 60),0),0)) AS ar_46_60_days'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.balance > 0 AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) BETWEEN 61 AND 90),0),0)) AS ar_61_90_days'),
				DB::raw('(IFNULL(NULLIF((SELECT SUM(collection_transactions.balance) FROM collection_transactions INNER JOIN collections ON collections.id = collection_transactions.collection_id WHERE collection_transactions.deleted_at IS NULL AND collections.customer_id = customers.id AND collection_transactions.type=\'add\' AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND DATEDIFF(NOW(), collection_transactions.due_date_at) > 90),0),0)) AS ar_91_plus_days')
			)
				->from('customers')
				->when($customerGroup != null, function ($query) use ($customerGroup) {
					$query->where('customers.customer_group_id', $customerGroup);
				})
				->leftJoin('collections', 'collections.customer_id', '=', 'customers.id')
				->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
				->where(function ($query) use ($search) {
					$query->where('customers.name', 'like', '%' . $search . '%')
						->orWhere('customers.company', 'like', '%' . $search . '%')
						->orWhere('municipalities.name', 'like', '%' . $search . '%')
						->orWhere('barangays.name', 'like', '%' . $search . '%');
				})
				->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id');
		}, 'account_receivables')
			->where('total', '>', 0)
			->orderBy('ar_1_15_days', 'DESC');

		if ((int) $perPage) {
			return $results->paginate((int) $perPage, ['*'], 'page', (int) $page);
		}
		return $results->get();
	}
	public function accountReceivables($salespersonId, $selectedCollectionGroup, $startDateRange, $endDateRange, $search, $perPage = null, $page = null)
	{
		$collectionTransactions = DB::table('collection_transactions')
			->select(
				'carts.reference_number as reference_number',
				'carts.si_number as si_number',
				'carts.dr_number as dr_number',
				'users.name as salesperson',
				DB::raw('CASE WHEN collection_transactions.due_date_at IS NOT NULL AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND collection_transactions.balance > 0 THEN DATEDIFF(DATE(NOW()), DATE(collection_transactions.due_date_at)) ELSE 0 END AS days_past_due'),
				'customers.id as customer_id',
				'customers.name',
				'municipalities.name as municipality',
				'barangays.name as barangay',
				'collection_groups.name as collection_group',
				'collection_transactions.id as collection_transaction_id',
				'collection_transactions.amount',
				'collection_transactions.due_date_at',
				'collection_transactions.balance',
				'collection_transactions.remarks',
				'collection_transactions.type',
				'collection_transactions.created_at',
				'collection_transactions.updated_at'
			)
			->join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
			->join('customers', 'customers.id', '=', 'collections.customer_id')
			->join('carts', 'carts.id', '=', 'collection_transactions.source_id')
			->join('salespersons', 'salespersons.id', '=', 'carts.salesperson_id')
			->join('users', 'users.id', '=', 'salespersons.user_id')
			->leftJoin('collection_groups', 'collection_groups.id', '=', 'collection_transactions.collection_group_id')
			->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
			->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
			->whereNull('customers.deleted_at')
			->whereNull('collection_transactions.deleted_at')
			->where('collection_transactions.type', '=', 'add')
			->where('collection_transactions.balance', '>', 0)
			->where('collection_transactions.source_type', '=', 'App\\Models\\Cart')
			->where('carts.salesperson_id', '=', $salespersonId)
			->where(function ($query) use ($search) {
				$query->where('customers.company', 'like', '%' . $search . '%')
					->orWhere('customers.personnel_name', 'like', '%' . $search . '%')
					->orWhere('municipalities.name', 'like', '%' . $search . '%')
					->orWhere('barangays.name', 'like', '%' . $search . '%')
					->orWhere('carts.reference_number', 'like', '%' . $search . '%')
					->orWhere('carts.si_number', 'like', '%' . $search . '%')
					->orWhere('carts.dr_number', 'like', '%' . $search . '%');
			})
			->when($selectedCollectionGroup != 'All', function ($query) use ($selectedCollectionGroup) {
				$query->where('collection_transactions.collection_group_id', $selectedCollectionGroup);
			})
			->when($startDateRange && $endDateRange, function ($query) use ($startDateRange, $endDateRange) {
				$query->whereDate('collection_transactions.due_date_at', '>=', $startDateRange)
					->whereDate('collection_transactions.due_date_at', '<=', $endDateRange);
			})
			->orderBy('collection_transactions.due_date_at', 'ASC');

		if ((int) $perPage) {
			return $collectionTransactions->paginate((int) $perPage, ['*'], 'page', (int) $page);
		}
		return $collectionTransactions->get();
	}

	public function getAgingAccountReceivablesSummary()
	{
		$result = DB::select("SELECT FORMAT(SUM(current), 2) AS current, 
			FORMAT(SUM(1_15_days), 2) AS  ar_1_15_days, 
			FORMAT(SUM(16_30_days), 2) AS  ar_16_30_days, 
			FORMAT(SUM(31_45_days), 2) AS  ar_31_45_days, 
			FORMAT(SUM(46_60_days), 2) AS ar_46_60_days, 
			FORMAT(SUM(31_90_days), 2) AS ar_61_90_days, 
			FORMAT(SUM(90_days_up), 2) AS ar_90_days_up FROM (
			SELECT days_past_due,
			SUM(IF(days_past_due = 0, balance, 0)) as current,
				SUM(IF(days_past_due BETWEEN 1 AND 15, balance, 0)) as 1_15_days,
				SUM(IF(days_past_due BETWEEN 16 AND 30, balance, 0)) as 16_30_days,
				SUM(IF(days_past_due BETWEEN 31 AND 45, balance, 0)) as 31_45_days,
				SUM(IF(days_past_due BETWEEN 46 AND 60, balance, 0)) as 46_60_days,
				SUM(IF(days_past_due BETWEEN 61 AND 90, balance, 0)) as 31_90_days,
				SUM(IF(days_past_due > 90, balance, 0)) as 90_days_up
				FROM (
			SELECT 
				CASE 
					WHEN collection_transactions.due_date_at IS NOT NULL AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND collection_transactions.balance > 0
					THEN DATEDIFF(DATE(NOW()), DATE(collection_transactions.due_date_at))
					ELSE 0
				END AS days_past_due,
				customers.id as customer_id, customers.`name`, 
				collection_transactions.id as collection_transaction_id, collection_transactions.amount, collection_transactions.due_date_at, collection_transactions.balance,
				collection_transactions.remarks, collection_transactions.`type`, collection_transactions.created_at, collection_transactions.updated_at
			FROM collection_transactions
			INNER JOIN collections ON collections.id = collection_transactions.collection_id
			INNER JOIN customers ON customers.id = collections.customer_id
			WHERE 
				customers.deleted_at IS NULL 
				AND collection_transactions.deleted_at IS NULL 
				AND collection_transactions.`type` = 'add'
				AND collection_transactions.balance > 0
			ORDER BY collection_transactions.created_at DESC) as aging_ar
			group by days_past_due) AS aging_summary");

		return $result[0];
	}

	function getAgingCustomers($minDays, $maxDays)
	{
		$query = DB::table('collection_transactions')
			->select(DB::raw('
				CASE 
					WHEN collection_transactions.due_date_at IS NOT NULL AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND collection_transactions.balance > 0
					THEN DATEDIFF(DATE(NOW()), DATE(collection_transactions.due_date_at))
					ELSE 0
				END AS days_past_due,
				customers.id as customer_id, customers.`name`, 
				collection_transactions.id as collection_transaction_id, collection_transactions.amount, collection_transactions.due_date_at, collection_transactions.balance,
				collection_transactions.remarks, collection_transactions.`type`, collection_transactions.created_at, collection_transactions.updated_at
			'))
			->join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
			->join('customers', 'customers.id', '=', 'collections.customer_id')
			->whereNull('customers.deleted_at')
			->whereNull('collection_transactions.deleted_at')
			->where('collection_transactions.type', '=', 'add')
			->where('collection_transactions.balance', '>', 0)
			->whereBetween('days_past_due', [$minDays, $maxDays])
			->orderBy('collection_transactions.due_date_at', 'asc')
			->get();

		return $query;
	}

	public function getMonthlySalesOfTheYear($date = 'due_date_at', $type, $year)
	{
		$months = collect([
			['month' => 1, 'month_name' => 'January'],
			['month' => 2, 'month_name' => 'February'],
			['month' => 3, 'month_name' => 'March'],
			['month' => 4, 'month_name' => 'April'],
			['month' => 5, 'month_name' => 'May'],
			['month' => 6, 'month_name' => 'June'],
			['month' => 7, 'month_name' => 'July'],
			['month' => 8, 'month_name' => 'August'],
			['month' => 9, 'month_name' => 'September'],
			['month' => 10, 'month_name' => 'October'],
			['month' => 11, 'month_name' => 'November'],
			['month' => 12, 'month_name' => 'December']
		]);

		$result = $months->map(function ($month) use ($date, $type, $year) {
			$total_amount = DB::table('collection_transactions')
				->select(DB::raw('IFNULL(SUM(amount), 0) as total_amount'))
				->where(DB::raw('MONTH(' . $date . ')'), '=', $month['month'])
				->where(DB::raw('YEAR(' . $date . ')'), '=', $year)
				->where('type', '=', $type)
				->whereNull('deleted_at')
				->value('total_amount');

			return [
				'month' => $month['month'],
				'total_amount' => $total_amount
			];
		});

		return $result->sortBy('month');
	}

	public function getMonthlyTransactionOfTheYear($date = 'due_date_at', $type, $year)
	{
		$months = collect([
			['month' => 1, 'month_name' => 'January'],
			['month' => 2, 'month_name' => 'February'],
			['month' => 3, 'month_name' => 'March'],
			['month' => 4, 'month_name' => 'April'],
			['month' => 5, 'month_name' => 'May'],
			['month' => 6, 'month_name' => 'June'],
			['month' => 7, 'month_name' => 'July'],
			['month' => 8, 'month_name' => 'August'],
			['month' => 9, 'month_name' => 'September'],
			['month' => 10, 'month_name' => 'October'],
			['month' => 11, 'month_name' => 'November'],
			['month' => 12, 'month_name' => 'December']
		]);

		$result = $months->map(function ($month) use ($date, $type, $year) {
			$total_transactions = DB::table('collection_transactions')
				->select(DB::raw('IFNULL(COUNT(id), 0) as total_transactions'))
				->where(DB::raw('MONTH(' . $date . ')'), '=', $month['month'])
				->where(DB::raw('YEAR(' . $date . ')'), '=', $year)
				->where('type', '=', $type)
				->whereNull('deleted_at')
				->value('total_transactions');

			return [
				'month' => $month['month'],
				'total_transactions' => $total_transactions
			];
		});

		return $result->sortBy('month');
	}

	public function getStatementOfAccounts(
		$collectionId,
		$isFullyPaid,
		$collectionGroupId = 'All',
		$loanId = 'All',
		$selectedFilter = 'outstanding-balance',
		$sortOrder = 'desc',
		$dateFilter = 'due_date_at',
		$startDateRange = null,
		$endDateRange = null,
		$perPage = null,
		$search = ''
	) {
		$query = CollectionTransaction::select(
			'customers.name',
			'collection_transactions.id',
			'collection_transactions.collection_id',
			'collection_transactions.collection_group_id',
			'collection_transactions.source_id',
			'collection_transactions.source_type',
			'collection_transactions.type',
			'collection_transactions.amount',
			'collection_transactions.balance',
			'collection_transactions.principal_balance',
			'collection_transactions.interest_balance',
			'collection_transactions.vat_balance',
			'collection_transactions.cancelled_cart_id',
			'collection_transactions.remarks',
			'collection_transactions.extra_parameter',
			'collection_transactions.transaction_code',
			'collection_transactions.payment_type',
			'collection_transactions.due_date_at as due_date_at',
			'collection_transactions.created_at as created_at',
			'collection_transactions.updated_at',
			'loans.id as loan_id',
			'loans.borrower_id',
			'loans.loan_number',
			'loans.total_amount as loan_total_amount',
			'borrowers.borrower_no',
			'borrowers.working_status as borrower_working_status',
			'amortization_schedules.due_date as amortization_due_date',
			'amortization_schedules.interest as amortization_interest',
			'amortization_schedules.principal_amount as amortization_principal_amount',
			'amortization_schedules.vat as amortization_vat',
			'amortization_schedules.running_balance as amortization_running_balance',
			'amortization_schedules.total_payment as amortization_total_payment',
			'parent_collection_transactions.id as parent_collection_transaction_id',
			'parent_collection_transactions.balance as parent_collection_transaction_balance',
			'parent_collection_transactions.remarks as parent_collection_transaction_remarks',
			'collection_groups.id as collection_group_id',
			'collection_groups.name as collection_group_name',
			'municipalities.name as municipality',
			'barangays.name as barangay',
			DB::raw("CASE
					WHEN collection_transactions.source_type = 'App\\\Models\\\Cart' THEN (SELECT COALESCE(IFNULL(CONCAT('SI #', carts.si_number), null), IFNULL(CONCAT('DR #', carts.dr_number), null)) as receipt_number FROM carts WHERE carts.id = collection_transactions.source_id LIMIT 1)
					ELSE NULL
				END AS receipt_number"),
			DB::raw("CASE
					WHEN collection_transactions.source_type = 'App\\\Models\\\Payment' THEN (SELECT is_bounced_check FROM payments WHERE payments.id = collection_transactions.source_id ORDER BY payments.id DESC LIMIT 1)
					ELSE 0
				END AS is_bounced_check")
		)
			->join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
			->join('customers', 'customers.id', '=', 'collections.customer_id')
			->leftJoin('loans', function ($join) {
				$join->on('loans.id', '=', 'collection_transactions.loan_id')
					->where('loans.confirmed_amortization', 1);
			})
			->leftJoin('amortization_schedules', 'amortization_schedules.id', '=', 'collection_transactions.amortization_schedule_id')
			->leftJoin('borrowers', 'borrowers.id', '=', 'collection_transactions.borrower_id')
			->leftJoin('collection_groups', 'collection_groups.id', '=', 'collection_transactions.collection_group_id')
			->leftJoin('collection_transactions as parent_collection_transactions', 'parent_collection_transactions.id', '=', 'collection_transactions.reference_id')
			->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
			->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
			->whereNull('collection_transactions.deleted_at')
			->where('collections.id', $collectionId)
			->when(env('LENDING'), function ($query) {
				$query->where('loans.state', '!=', LoanState::CANCELLED);
			})
			// ->where('collection_transactions.type', '!=', CollectionTransactionType::CANCEL)
			->when($collectionGroupId != 'All', function ($query) use ($collectionGroupId) {
				$query->where('collection_transactions.collection_group_id', $collectionGroupId);
			})
			->when($loanId != 'All', function ($query) use ($loanId) {
				$query->where('collection_transactions.loan_id', $loanId);
			})
			->when(
				checkIfValidDate($startDateRange) && checkIfValidDate($endDateRange),
				function ($query) use ($dateFilter, $startDateRange, $endDateRange) {
					$query->whereBetween('collection_transactions.' . $dateFilter, [$startDateRange, $endDateRange]);
				}
			)
			->when($isFullyPaid, function ($query) {
				$query->where('collection_transactions.balance', '<=', 0)->where('collection_transactions.type', 'add');
			});

		if ($search != '') {
			$query->join('carts', function ($join) {
				$join->on('carts.id', '=', 'collection_transactions.source_id')
					->where('collection_transactions.source_type', Cart::class);
			})
			->where(function ($query) use ($search) {
				$query->where('collection_transactions.id', 'LIKE', '%' . $search . '%')
					->orWhere('carts.si_number', 'LIKE', '%' . $search . '%')
					->orWhere('carts.dr_number', 'LIKE', '%' . $search . '%')
					->orWhere('carts.po_number', 'LIKE', '%' . $search . '%')
					->orWhere('carts.total_sales', 'LIKE', '%' . $search . '%');
			});
		}

		if (!$isFullyPaid) {
			switch ($selectedFilter) {
				case 'All': 
					$query->orderBy('id', $sortOrder);
					break;
	
				case 'outstanding-balance':
					$query->where('collection_transactions.type', 'add')
						->where('collection_transactions.balance', '>', 0)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'payment':
					$query->where('collection_transactions.source_type', Payment::class)
						->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'amortization':
					$query->where('collection_transactions.source_type', AmortizationSchedule::class)
						->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'principal':
					$query->where('collection_transactions.source_type', Payment::class)
						->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_PRINCIPAL)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'interest':
					$query->where('collection_transactions.source_type', Payment::class)
						->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_INTEREST)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'vat':
					$query->where('collection_transactions.source_type', Payment::class)
						->where('collection_transactions.payment_type', PaymentAmountType::LENDING_LOAN_VAT)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'loan-charges':
					$query->where('collection_transactions.source_type', LoanPenalty::class)
						->where('collection_transactions.extra_parameter', ChargeType::CHARGES)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'loan-penalty':
					$query->where('collection_transactions.source_type', LoanPenalty::class)
						->where('collection_transactions.extra_parameter', ChargeType::PENALTY)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
	
				case 'partially-paid':
					$query->whereHas('payments')
						->where('collection_transactions.balance', '>', 0)
							->orderBy('collection_transactions.balance', $sortOrder);
					break;
	
				case 'cancel':
					$query->where('collection_transactions.type', CollectionTransactionType::CANCEL)
							->orderBy('collection_transactions.due_date_at', $sortOrder);
					break;
			}
		}

		if (!is_null($perPage)) {
			return $query->paginate($perPage);
		}

		return $query->get();
	}

	public function getAccountReceivablesPastDueDays($search, $from, $to = null, $perPage = null)
	{
		$query = CollectionTransaction::selectRaw('
				CASE 
					WHEN collection_transactions.due_date_at IS NOT NULL AND DATE(collection_transactions.due_date_at) < DATE(NOW()) AND collection_transactions.balance > 0
					THEN DATEDIFF(DATE(NOW()), DATE(collection_transactions.due_date_at))
					ELSE 0
				END AS days_past_due,
				customers.id as customer_id, 
				customers.name, 
				collection_transactions.id as collection_transaction_id, 
				collection_transactions.amount, 
				collection_transactions.due_date_at, 
				collection_transactions.balance,
				collection_transactions.remarks, 
				collection_transactions.source_id,
				collection_transactions.source_type,
				collection_transactions.type,
				collection_transactions.created_at, 
				collection_transactions.updated_at
			')
			->join('collections', 'collections.id', '=', 'collection_transactions.collection_id')
			->join('customers', 'customers.id', '=', 'collections.customer_id')
			->whereNull('customers.deleted_at')
			->whereNull('collection_transactions.deleted_at')
			->where('collection_transactions.type', 'add')
			->where('collection_transactions.balance', '>', 0)
			->whereDate('collection_transactions.due_date_at', '<=', now()->toDateString())
			->where('customers.name', 'LIKE', '%' . $search . '%')
			->when($from && $to, function ($query) use ($from, $to) {
				$query->havingRaw('days_past_due BETWEEN ? AND ? ', [$from, $to]);
			})
			->when($from && !$to, function ($query) use ($from) {
				$query->havingRaw('days_past_due > ? ', [$from]);
			})
			->orderByDesc('days_past_due');

		if (!is_null($perPage)) {
			return $query->paginate($perPage);
		}

		return $query->get();
	}
}
