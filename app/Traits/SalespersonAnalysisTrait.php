<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

trait SalespersonAnalysisTrait
{
	// Todo: to remove and replace by getCustomersSalesBySalesperson
    public function customersSalesComparison($currentYear, $currentMonth, $lastMonth, $last2Month, $salespersonId)
    {
        $customers = Customer::select('customers.id', 'customers.name',  'municipalities.name as municipality', 'barangays.name as barangay')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ?
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $salespersonId]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $salespersonId]
            )
            ->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
            ->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
            ->where('customer_salesperson.salesperson_id', '=', $salespersonId)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $lastMonthSales = Customer::select('customers.id', 'customers.name')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? 
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($lastMonth))), $salespersonId]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($lastMonth))), $salespersonId]
            )
            ->where('customer_salesperson.salesperson_id', '=', $salespersonId)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $last2MonthSales = Customer::select('customers.id', 'customers.name')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? 
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($last2Month))), $salespersonId]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($last2Month))), $salespersonId]
            )
            ->where('customer_salesperson.salesperson_id', '=', $salespersonId)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $consolidatedCustomers = [];

        foreach ($customers as $customer) {
            $consolidatedCustomers[$customer->id]['id'] = $customer->id;
            $consolidatedCustomers[$customer->id]['name'] = $customer->name;
            $consolidatedCustomers[$customer->id]['municipality'] = $customer->municipality;
            $consolidatedCustomers[$customer->id]['barangay'] = $customer->barangay;
            $consolidatedCustomers[$customer->id]['currentMonth'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['currentMonthTotalSales'] = $customer->total_sales;
        }

        foreach ($lastMonthSales as $customer) {
            $consolidatedCustomers[$customer->id]['lastMonth'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['lastMonthTotalSales'] = $customer->total_sales;
        }

        foreach ($last2MonthSales as $customer) {
            $consolidatedCustomers[$customer->id]['last2Month'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['last2MonthTotalSales'] = $customer->total_sales;
        }

        return $consolidatedCustomers;
    }

	/**
	 * Get a list of customers with their current and last month purchase orders and sales.
	 *
	 * @param int $salespersonId
	 * @param string $sortField
	 * @param string $sortOrder
	 * @param int|null $perPage
	 *
	 * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Support\Collection
	 */
	function getCustomersSalesBySalesperson(int $salespersonId, string $sortField = 'name', string $sortOrder = 'asc', ?int $perPage = null)
	{
		$query = DB::table('customers')
			->select('customers.id', 'customers.name', 'municipalities.name as municipality', 'barangays.name as barangay')
			->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as current_month_po", [$salespersonId])
			->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as current_month_sales", [$salespersonId])
			->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_month_po",[$salespersonId])
			->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_month_sales",[$salespersonId])
			->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_2_month_po",[$salespersonId])
			->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_2_month_sales",[$salespersonId])
			->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_3_month_po",[$salespersonId])
			->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_3_month_sales",[$salespersonId])
			->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
			->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
			->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
			->where('customer_salesperson.salesperson_id', '=', $salespersonId);

		switch ($sortField) {
			case 'municipality':
				$query->orderBy('municipalities.name', $sortOrder);
				break;
			case 'barangay':
				$query->orderBy('barangays.name', $sortOrder);
				break;
			case 'current_month_sales':
				$query->orderBy('current_month_sales', $sortOrder);
				break;
			case 'last_month_sales':
				$query->orderBy('last_month_sales', $sortOrder);
				break;
			case 'last_2_month_sales':
				$query->orderBy('last_2_month_sales', $sortOrder);
				break;
			case 'last_3_month_sales':
				$query->orderBy('last_3_month_sales', $sortOrder);
				break;
			case 'name':
			default:
				$query->orderBy('customers.name', $sortOrder);
				break;
		}

		if ($perPage !== null) {
			return $query->paginate($perPage);
		}

		return $query->get();
	}


    public function weeksOfCurrentMonth(
        $currentYear,
        $currentMonth,
        $firstWeek,
        $secondWeek,
        $thirdWeek,
        $fourthWeek,
        $fifthWeek,
        $salespersonId,
        $paginate = true
    ) {
        $salesPerCustomer = DB::table('customer_salesperson')
            ->select('customers.id', 'customers.name', 'municipalities.name as municipality', 'barangays.name as barangay')
            ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week1', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $firstWeek, $salespersonId])
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week1',  [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $firstWeek, $salespersonId])
            ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week2', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $secondWeek, $salespersonId])
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week2', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $secondWeek, $salespersonId])
            ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week3', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $thirdWeek, $salespersonId])
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week3', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $thirdWeek, $salespersonId])
            ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week4',  [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $fourthWeek, $fifthWeek, $salespersonId])
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week4',  [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $fourthWeek, $fifthWeek, $salespersonId])
            ->join('customers', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
            ->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
			->where('customer_salesperson.salesperson_id', '=', $salespersonId);

        if ($paginate) {
            $salesPerCustomer->paginate();
        }

        return $salesPerCustomer->get();
    }

    public function itemsSalesComparison($currentYear, $currentMonth, $lastMonth, $last2Month, $salespersonId, $supplierId)
    {
        $items = Item::selectRaw(
            'items.id, items.name, IFNULL(NULLIF(
            	(SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? 
				AND carts.salesperson_id = ?),0),0) AS quantity_sold',
            [
                intval(date('Y', strtotime($currentYear))),
                intval(date('m', strtotime($currentMonth))),
                $salespersonId
            ]
        )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $lastMonthSales = Item::selectRaw(
            'items.id, items.name, IFNULL(NULLIF(
            	(SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? 
				AND carts.salesperson_id = ?) ,0),0) AS quantity_sold',
            [
                intval(date('Y', strtotime($currentYear))),
                intval(date('m', strtotime($lastMonth))),
                $salespersonId
            ]
        )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $last2MonthSales = Item::selectRaw(
            'items.id, items.name, IFNULL(NULLIF(
            	(SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? 
				AND carts.salesperson_id = ?),0),0) AS quantity_sold',
            [
                intval(date('Y', strtotime($currentYear))),
                intval(date('m', strtotime($last2Month))),
                $salespersonId
            ]
        )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $consolidatedItems = [];

        foreach ($items as $item) {
            $consolidatedItems[$item->id]['id'] = $item->id;
            $consolidatedItems[$item->id]['name'] = $item->name;
            $consolidatedItems[$item->id]['currentMonth'] = $item->quantity_sold;
        }

        foreach ($lastMonthSales as $item) {
            $consolidatedItems[$item->id]['lastMonth'] = $item->quantity_sold;
        }

        foreach ($last2MonthSales as $item) {
            $consolidatedItems[$item->id]['last2Month'] = $item->quantity_sold;
            $consolidatedItems[$item->id]['colors'] = $this->getitemsSalesComparisonColor($consolidatedItems[$item->id]);
        }

        return $consolidatedItems;
    }

    private function getItemsSalesComparisonColor($item)
    {
        $colors = [];

        $numbers = array(floatVal($item['currentMonth']), floatVal($item['lastMonth']), floatVal($item['last2Month']));
        $max_value = max($numbers); // returns 25
        $max_index = array_search($max_value, $numbers); // returns 4

        $colors['currentMonthColor'] = '';
        $colors['lastMonthColor'] = '';
        $colors['last2MonthColor'] = '';
        if ($max_index == 0 && floatVal($item['currentMonth']) > 0) {
            $colors['currentMonthColor'] = 'green';
        } elseif ($max_index == 1 && floatVal($item['lastMonth']) > 0) {
            $colors['lastMonthColor'] = 'green';
        } elseif ($max_index == 2 && floatVal($item['last2Month']) > 0) {
            $colors['last2MonthColor'] = 'green';
        }

        $min_value = min($numbers); // returns 25
        $min_index = array_search($min_value, $numbers); // returns 4

        if ($min_index == 0) {
            $colors['currentMonthColor'] = 'red';
        } elseif ($min_index == 1) {
            $colors['lastMonthColor'] = 'red';
        } elseif ($min_index == 2) {
            $colors['last2MonthColor'] = 'red';
        }

        if (floatVal($item['currentMonth']) <= 0) {
            $colors['currentMonthColor'] = 'red';
        }

        if (floatVal($item['lastMonth']) <= 0) {
            $colors['lastMonthColor'] = 'red';
        }

        if (floatVal($item['last2Month']) <= 0) {
            $colors['last2MonthColor'] = 'red';
        }

        return $colors;
    }

    public function weeklyItemActivities(
        $currentYear,
        $currentMonth,
        $firstWeek,
        $secondWeek,
        $thirdWeek,
        $fourthWeek,
        $fifthWeek,
        $salespersonId,
        $supplierId
    ) {
        $firstWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw(
                'IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $firstWeek,
                    $salespersonId
                ]
            )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $secondWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw(
                'IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $secondWeek,
                    $salespersonId
                ]
            )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $thirdWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw(
                'IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $thirdWeek,
                    $salespersonId
                ]
            )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $fourthWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw(
                'IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $fourthWeek,
                    $salespersonId
                ]
            )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $fifthWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw(
                'IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $fifthWeek,
                    $salespersonId
                ]
            )
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                return $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
                    ->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->get();

        $weeklyItemActivities = [];

        foreach ($firstWeekActivities as $item) {
            $weeklyItemActivities[$item->id]['id'] = $item->id;
            $weeklyItemActivities[$item->id]['name'] = $item->name;
            $weeklyItemActivities[$item->id]['firstWeek'] = $item->quantity_sold;
        }

        foreach ($secondWeekActivities as $item) {
            $weeklyItemActivities[$item->id]['secondWeek'] = $item->quantity_sold;
        }

        foreach ($thirdWeekActivities as $item) {
            $weeklyItemActivities[$item->id]['thirdWeek'] = $item->quantity_sold;
        }

        foreach ($fourthWeekActivities as $item) {
            $weeklyItemActivities[$item->id]['fourthWeek'] = $item->quantity_sold;
        }

        foreach ($fifthWeekActivities as $item) {
            $weeklyItemActivities[$item->id]['fourthWeek'] = $weeklyItemActivities[$item->id]['fourthWeek'] + $item->quantity_sold;
            $weeklyItemActivities[$item->id]['colors'] = $this->getWeeklyItemActivitiesColor($weeklyItemActivities[$item->id]);
        }

        return $weeklyItemActivities;
    }

    private function getWeeklyItemActivitiesColor($item)
    {
        $colors = [];

        $numbers = array(floatVal($item['firstWeek']), floatVal($item['secondWeek']), floatVal($item['thirdWeek']), floatVal($item['fourthWeek']));
        $max_value = max($numbers); // returns 25
        $max_index = array_search($max_value, $numbers); // returns 4

        $colors['firstWeekColor'] = '';
        $colors['secondWeekColor'] = '';
        $colors['thirdWeekColor'] = '';
        $colors['fourthWeekColor'] = '';

        if ($max_index == 0 && floatVal($item['firstWeek']) > 0) {
            $colors['firstWeekColor'] = 'green';
        } elseif ($max_index == 1 && floatVal($item['secondWeek']) > 0) {
            $colors['secondWeekColor'] = 'green';
        } elseif ($max_index == 2 && floatVal($item['thirdWeek']) > 0) {
            $colors['thirdWeekColor'] = 'green';
        } elseif ($max_index == 3 && floatVal($item['fourthWeek']) > 0) {
            $colors['fourthWeekColor'] = 'green';
        }

        $min_value = min($numbers); // returns 25
        $min_index = array_search($min_value, $numbers); // returns 4

        if ($min_index == 0 && floatVal($item['firstWeek']) > 0) {
            $colors['firstWeekColor'] = 'red';
        } elseif ($min_index == 1 && floatVal($item['secondWeek']) > 0) {
            $colors['secondWeekColor'] = 'red';
        } elseif ($min_index == 2 && floatVal($item['thirdWeek']) > 0) {
            $colors['thirdWeekColor'] = 'red';
        } elseif ($min_index == 3 && floatVal($item['fourthWeek']) > 0) {
            $colors['fourthWeekColor'] = 'red';
        }

        if (floatVal($item['firstWeek']) <= 0) {
            $colors['firstWeekColor'] = 'red';
        }

        if (floatVal($item['secondWeek']) <= 0) {
            $colors['secondWeekColor'] = 'red';
        }

        if (floatVal($item['thirdWeek']) <= 0) {
            $colors['thirdWeekColor'] = 'red';
        }

        if (floatVal($item['fourthWeek']) <= 0) {
            $colors['fourthWeekColor'] = 'red';
        }

        return $colors;
    }
}
