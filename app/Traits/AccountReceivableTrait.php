<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

trait AccountReceivableTrait
{
    public function accountReceivables($salespersonId, $selectedCollectionGroup, $startDateRange, $endDateRange, $search, $paginate = true)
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

        if ($paginate) {
            return $collectionTransactions->paginate();
        }

        return $collectionTransactions->get();
    }
}
