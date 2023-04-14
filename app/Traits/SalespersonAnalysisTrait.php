<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

trait SalespersonAnalysisTrait
{
    /**
     * Get a list of customers with their current and last month purchase orders and sales.
     *
     * @param int $salespersonId
     * @param string $sortField
     * @param string $sortOrder
     * @param string $search
     * @param int|null $perPage
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Support\Collection
     */
    function getCustomerSalesByLastFourMonths(int $salespersonId = null, string $sortField = 'name', string $sortOrder = 'asc', $search, ?int $perPage = null)
    {
        $query = DB::table('customers')
            ->select('customers.id', 'customers.name', 'municipalities.name as municipality', 'barangays.name as barangay');
        
        if (!is_null($salespersonId)) {
            $query->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as current_month_po", 
                    [$salespersonId])
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as current_month_sales", 
                    [$salespersonId])
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_month_po", 
                    [$salespersonId])
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_month_sales", 
                    [$salespersonId])
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_2_month_po", 
                    [$salespersonId])
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_2_month_sales", 
                    [$salespersonId])
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_3_month_po", 
                    [$salespersonId])
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_3_month_sales", 
                    [$salespersonId]);
        } else {
            $query->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.customer_id = customers.id) as current_month_po")
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.customer_id = customers.id),0),0) as current_month_sales")
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.customer_id = customers.id) as last_month_po")
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.customer_id = customers.id),0),0) as last_month_sales")
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.customer_id = customers.id) as last_2_month_po")
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.customer_id = customers.id),0),0) as last_2_month_sales")
                ->selectRaw("(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.customer_id = customers.id) as last_3_month_po")
                ->selectRaw("IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.customer_id = customers.id),0),0) as last_3_month_sales");
        }

        $query->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
        ->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
        ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
        ->where(function ($query) use ($search) {
            $query->where('customers.name', 'like', '%' . $search . '%')
                ->orWhere('municipalities.name', 'like', '%' . $search . '%')
                ->orWhere('barangays.name', 'like', '%' . $search . '%');
        })->when($salespersonId, function ($query) use ($salespersonId) {
            $query->where('customer_salesperson.salesperson_id', '=', $salespersonId);
        }); 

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
            case 'current_month_po':
                $query->orderBy('current_month_po', $sortOrder);
                break;
            case 'last_month_po':
                $query->orderBy('last_month_po', $sortOrder);
                break;
            case 'last_2_month_po':
                $query->orderBy('last_2_month_po', $sortOrder);
                break;
            case 'last_3_month_po':
                $query->orderBy('last_3_month_po', $sortOrder);
                break;
            case 'name':
            default:
                $query->orderBy('customers.name', $sortOrder);
                break;
        }

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    /**
     * Get a list of customers with their current and last month purchase orders and sales.
     *
     * @param int $firstWeek
     * @param int $secondWeek
     * @param int $thirdWeek
     * @param int $fourthWeek
     * @param int $fifthWeek
     * @param int $salespersonId
     * @param string $sortField
     * @param string $sortOrder
     * @param string $search
     * @param int|null $perPage
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Support\Collection
     */
    public function getCustomerSalesByWeeksOfCurrentMonth(
        int $firstWeek,
        int $secondWeek,
        int $thirdWeek,
        int $fourthWeek,
        int $fifthWeek,
        int $salespersonId = null,
        string $sortField = 'name',
        string $sortOrder = 'asc',
        $search,
        ?int $perPage = null
    ) {
        $query = DB::table('customer_salesperson')
            ->select('customers.id', 'customers.name', 'municipalities.name as municipality', 'barangays.name as barangay');

        if (!is_null($salespersonId)) {
            $query->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week1', 
                    [$firstWeek, $salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week1', 
                    [$firstWeek, $salespersonId])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week2', 
                    [$secondWeek, $salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND WEEK(carts.receipt_date) = ? 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week2', 
                    [$secondWeek, $salespersonId])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week3', 
                    [$thirdWeek, $salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week3', 
                    [$thirdWeek, $salespersonId])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? 
                    AND carts.customer_id = customers.id) as po_week4',  
                    [$fourthWeek, $fifthWeek, $salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? 
                    AND carts.customer_id = customers.id),0),0) as sales_week4',  
                    [$fourthWeek, $fifthWeek, $salespersonId]);
        } else {
            $query->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week1', 
                    [$firstWeek])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id),0),0) as sales_week1', 
                    [$firstWeek])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week2', 
                    [$secondWeek])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND WEEK(carts.receipt_date) = ? 
                    AND carts.customer_id = customers.id),0),0) as sales_week2', 
                    [$secondWeek])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week3', 
                    [$thirdWeek])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id),0),0) as sales_week3', 
                    [$thirdWeek])
                ->selectRaw('(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) 
                    AND carts.customer_id = customers.id) as po_week4',  
                    [$fourthWeek, $fifthWeek])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) 
                    AND carts.customer_id = customers.id),0),0) as sales_week4',  
                    [$fourthWeek, $fifthWeek]);
        }
        $query->join('customers', 'customers.id', '=', 'customer_salesperson.customer_id')
        ->leftJoin('municipalities', 'municipalities.id', '=', 'customers.municipality_id')
        ->leftJoin('barangays', 'barangays.id', '=', 'customers.barangay_id')
        ->where(function ($query) use ($search) {
            $query->where('customers.name', 'like', '%' . $search . '%')
                ->orWhere('municipalities.name', 'like', '%' . $search . '%')
                ->orWhere('barangays.name', 'like', '%' . $search . '%');
        })->when($salespersonId, function ($query) use ($salespersonId) {
            $query->where('customer_salesperson.salesperson_id', '=', $salespersonId);
        });

        switch ($sortField) {
            case 'municipality':
                $query->orderBy('municipalities.name', $sortOrder);
                break;
            case 'barangay':
                $query->orderBy('barangays.name', $sortOrder);
                break;
            case 'sales_week1':
                $query->orderBy('sales_week1', $sortOrder);
                break;
            case 'sales_week2':
                $query->orderBy('sales_week2', $sortOrder);
                break;
            case 'sales_week3':
                $query->orderBy('sales_week3', $sortOrder);
                break;
            case 'sales_week4':
                $query->orderBy('sales_week4', $sortOrder);
                break;
            case 'po_week1':
                $query->orderBy('po_week1', $sortOrder);
                break;
            case 'po_week2':
                $query->orderBy('po_week2', $sortOrder);
                break;
            case 'po_week3':
                $query->orderBy('po_week3', $sortOrder);
                break;
            case 'po_week4':
                $query->orderBy('po_week4', $sortOrder);
                break;
            case 'name':
            default:
                $query->orderBy('customers.name', $sortOrder);
                break;
        }

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function getItemSalesReportLastFourMonths($salespersonId = null, $supplierId = 'All', $sortField = 'name', $sortOrder = 'asc', $search = null, $perPage = null)
    {
        $query = DB::table('items')
            ->select('items.id', 'items.name');

        if (!is_null($salespersonId)) {
            $query->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                        WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                        AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH))
                        AND carts.salesperson_id = ? AND carts.state = "Completed"), 0), 0) AS last_3_months_sold', [$salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                        WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                        AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH))
                        AND carts.salesperson_id = ? AND carts.state = "Completed"), 0), 0) AS last_2_months_sold', [$salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                        WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                        AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH))
                        AND carts.salesperson_id = ? AND carts.state = "Completed"), 0), 0) AS last_month_sold', [$salespersonId])
                ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                        WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(NOW()) 
                        AND MONTH(carts.receipt_date) = MONTH(NOW())
                        AND carts.salesperson_id = ? AND carts.state = "Completed"), 0), 0) AS current_month_sold', [$salespersonId]);
        } else {
            $query->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                    WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH))
                    AND carts.state = "Completed"), 0), 0) AS last_3_months_sold')
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                    WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH))
                    AND carts.state = "Completed"), 0), 0) AS last_2_months_sold')
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                    WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH))
                    AND carts.state = "Completed"), 0), 0) AS last_month_sold')
            ->selectRaw('IFNULL(NULLIF((SELECT SUM(quantity) FROM cart_items INNER JOIN carts ON carts.id = cart_items.cart_id 
                    WHERE cart_items.item_id = items.id AND YEAR(carts.receipt_date) = YEAR(NOW()) 
                    AND MONTH(carts.receipt_date) = MONTH(NOW())
                    AND carts.state = "Completed"), 0), 0) AS current_month_sold');
        }

        $query->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
            ->leftJoin('cart_items', function ($join) use ($salespersonId) {
                $join->on('cart_items.item_id', '=', 'items.id')
                    ->leftJoin('carts', function ($join) use ($salespersonId) {
                        $join->on('carts.id', '=', 'cart_items.cart_id')
                            ->where('carts.state', '=', 'Completed')
                            ->where('carts.salesperson_id', '=', $salespersonId);
                    })
                    ->whereYear('carts.receipt_date', '=', date('Y'))
                    ->whereMonth('carts.receipt_date', '=', date('m'));
            })
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                $query->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->when($search, function ($query, $search) {
                return $query->where('items.name', 'like', '%' . $search . '%');
            })
            ->groupBy('items.id', 'items.name');

        switch ($sortField) {
            case 'current_month_sold':
                $query->orderBy('current_month_sold', $sortOrder);
                break;
            case 'last_month_sold':
                $query->orderBy('last_month_sold', $sortOrder);
                break;
            case 'last_2_months_sold':
                $query->orderBy('last_2_months_sold', $sortOrder);
                break;
            case 'last_3_months_sold':
                $query->orderBy('last_3_months_sold', $sortOrder);
                break;
            case 'name':
            default:
                $query->orderBy('items.name', $sortOrder);
                break;
        }

        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

    public function itemSalesByWeeksOfCurrentMonth(
        $currentYear,
        $currentMonth,
        $firstWeek,
        $secondWeek,
        $thirdWeek,
        $fourthWeek,
        $fifthWeek,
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
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $firstWeek,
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
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $secondWeek,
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
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $thirdWeek,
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
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $fourthWeek,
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
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold',
                [
                    $currentYear, intval(date('m', strtotime($currentMonth))),
                    $fifthWeek,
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
