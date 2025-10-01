<?php

namespace App\Traits;

use App\Models\Cart;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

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
            $query->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as current_month_po",
                [$salespersonId]
            )
                ->selectRaw(
                    "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as current_month_sales",
                    [$salespersonId]
                )
                ->selectRaw(
                    "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_month_po",
                    [$salespersonId]
                )
                ->selectRaw(
                    "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_month_sales",
                    [$salespersonId]
                )
                ->selectRaw(
                    "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_2_month_po",
                    [$salespersonId]
                )
                ->selectRaw(
                    "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_2_month_sales",
                    [$salespersonId]
                )
                ->selectRaw(
                    "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as last_3_month_po",
                    [$salespersonId]
                )
                ->selectRaw(
                    "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' 
                    AND YEAR(carts.receipt_date) = YEAR(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as last_3_month_sales",
                    [$salespersonId]
                );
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
            $query->selectRaw(
                '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week1',
                [$firstWeek, $salespersonId]
            )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week1',
                    [$firstWeek, $salespersonId]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week2',
                    [$secondWeek, $salespersonId]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND WEEK(carts.receipt_date) = ? 
                    AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week2',
                    [$secondWeek, $salespersonId]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as po_week3',
                    [$thirdWeek, $salespersonId]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as sales_week3',
                    [$thirdWeek, $salespersonId]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? 
                    AND carts.customer_id = customers.id) as po_week4',
                    [$fourthWeek, $fifthWeek, $salespersonId]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) AND carts.salesperson_id = ? 
                    AND carts.customer_id = customers.id),0),0) as sales_week4',
                    [$fourthWeek, $fifthWeek, $salespersonId]
                );
        } else {
            $query->selectRaw(
                '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week1',
                [$firstWeek]
            )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id),0),0) as sales_week1',
                    [$firstWeek]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week2',
                    [$secondWeek]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) AND WEEK(carts.receipt_date) = ? 
                    AND carts.customer_id = customers.id),0),0) as sales_week2',
                    [$secondWeek]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id) as po_week3',
                    [$thirdWeek]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND WEEK(carts.receipt_date) = ? AND carts.customer_id = customers.id),0),0) as sales_week3',
                    [$thirdWeek]
                )
                ->selectRaw(
                    '(SELECT COUNT(1) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) 
                    AND carts.customer_id = customers.id) as po_week4',
                    [$fourthWeek, $fifthWeek]
                )
                ->selectRaw(
                    'IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.`state` = "Completed" 
                    AND YEAR(carts.receipt_date) = YEAR(NOW()) AND MONTH(carts.receipt_date) = MONTH(NOW()) 
                    AND (WEEK(carts.receipt_date) = ? OR WEEK(carts.receipt_date) = ?) 
                    AND carts.customer_id = customers.id),0),0) as sales_week4',
                    [$fourthWeek, $fifthWeek]
                );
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

    public function getWeeklySalesByItem(
        $week1, $week2, $week3, $week4, 
        $salespersonId = null, $supplierId = 'All', 
        $sortField = 'name', $sortOrder = 'asc',
        $search, $perPage = null)
    {
        $week1_total_quantity = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) ='.$week1.', cart_items.quantity, 0))');
        $week1_total_sales = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) ='.$week1.',cart_items.total_amount, 0))');
        $week2_total_quantity = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week2.', cart_items.quantity, 0))');
        $week2_total_sales = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week2.', cart_items.total_amount, 0))');
        $week3_total_quantity = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week3.', cart_items.quantity, 0))');
        $week3_total_sales = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week3.', cart_items.total_amount, 0))');
        $week4_total_quantity = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week4.', cart_items.quantity, 0))');
        $week4_total_sales = DB::raw('SUM(IF(WEEK(cart_items.receipt_date) = '.$week4.', cart_items.total_amount, 0))');

        $query = DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->join('items', 'items.id', '=', 'cart_items.item_id')
            ->join('supplier_items', 'supplier_items.item_id', '=', 'items.id')
            ->select(
                'items.id',
                'items.name AS name',
                DB::raw("{$week1_total_quantity} AS week1_total_quantity"),
                DB::raw("{$week1_total_sales} AS week1_total_sales"),
                DB::raw("{$week2_total_quantity} AS week2_total_quantity"),
                DB::raw("{$week2_total_sales} AS week2_total_sales"),
                DB::raw("{$week3_total_quantity} AS week3_total_quantity"),
                DB::raw("{$week3_total_sales} AS week3_total_sales"),
                DB::raw("{$week4_total_quantity} AS week4_total_quantity"),
                DB::raw("{$week4_total_sales} AS week4_total_sales")
            )
            ->whereYear('cart_items.receipt_date', '=', now()->year)
            ->whereMonth('cart_items.receipt_date', '=', now()->month)
            ->where('carts.state', '=', 'Completed')
            ->when($supplierId != 'All', function ($query) use ($supplierId) {
                $query->where('supplier_items.supplier_id', '=', $supplierId);
            })
            ->when($salespersonId, function ($query) use ($salespersonId) {
                $query->where('carts.salesperson_id', '=', $salespersonId);
            })
            ->where('name', 'LIKE', '%' . $search . '%')
            ->groupBy('cart_items.item_id', 'items.id', 'name');

        switch ($sortField) {
            case 'name':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week1_total_quantity':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week2_total_quantity':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week3_total_quantity':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week4_total_quantity':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week1_total_sales':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week2_total_sales':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week3_total_sales':
                $query->orderBy($sortField, $sortOrder);
                break;
            case 'week4_total_sales':
                $query->orderBy($sortField, $sortOrder);
                break;
        }
        
        if (!is_null($perPage)) {
            return $query->paginate($perPage);
        }

        return $query->get();
    }

	function getLast4MonthsSales() {
		$currentMonthSales = Cart::selectRaw('SUM(total_sales) as sales')
					->whereBetween('receipt_date', [
						now()->startOfMonth()->toDateTimeString(),
						now()->endOfMonth()->toDateTimeString(),
					])
					->where('state', 'Completed')
					->pluck('sales')
					->first();

		$lastMonthSales = Cart::selectRaw('SUM(total_sales) as sales')
					->whereBetween('receipt_date', [
						now()->subMonth(1)->startOfMonth()->toDateTimeString(),
						now()->subMonth(1)->endOfMonth()->toDateTimeString(),
					])
					->where('state', 'Completed')
					->pluck('sales')
					->first();

		$last2MonthsSales = Cart::selectRaw('SUM(total_sales) as sales')
						->whereBetween('receipt_date', [
							now()->subMonth(2)->startOfMonth()->toDateTimeString(),
							now()->subMonth(2)->endOfMonth()->toDateTimeString(),
						])
						->where('state', 'Completed')
						->pluck('sales')
						->first();

		$last3MonthsSales = Cart::selectRaw('SUM(total_sales) as sales')
						->whereBetween('receipt_date', [
							now()->subMonth(3)->startOfMonth()->toDateTimeString(),
							now()->subMonth(3)->endOfMonth()->toDateTimeString(),
						])
						->where('state', 'Completed')
						->pluck('sales')
						->first();

		return [
			'currentMonthSales' => $currentMonthSales,
			'lastMonthSales' => $lastMonthSales,
			'last2MonthsSales' => $last2MonthsSales,
			'last3MonthsSales' => $last3MonthsSales
		];
	}

	public function getSalesPerSalespersonLast4Months($search) {
        $startDate = Carbon::now()->startOfMonth()->subMonths(3)->format('Y-m-d');

        $sales = DB::table('salespersons')
            ->select('salespersons.id', 'salespersons.description', 'users.id as user_id', 'users.name',
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(NOW()) THEN carts.total_sales ELSE 0 END) AS current_month_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_month_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_2_months_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_3_months_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) >= MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) THEN carts.total_sales ELSE 0 END) AS total_sales')
            )
            ->join('users', 'users.id', '=', 'salespersons.user_id')
            ->leftJoin('carts', function ($join) use ($startDate) {
                $join->on('carts.salesperson_id', '=', 'salespersons.id')
                    ->where('carts.state', '=', 'Completed')
                    ->where('carts.receipt_date', '>=', $startDate);
            })
            ->where('users.name', 'LIKE', '%' . $search . '%')
            ->groupBy('salespersons.id', 'salespersons.description', 'user_id', 'users.name')
            ->orderByDesc('total_sales')
            ->paginate(15);

        return $sales;
	}

    public function getSalespersonSalesForLast4Months($salespersonId)
    {
        $startDate = Carbon::now()->startOfMonth()->subMonths(3)->format('Y-m-d');

        $sales = DB::table('carts')
            ->select(
                'salespersons.id',
                'salespersons.description',
                'users.id as user_id',
                'users.name',
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(NOW()) THEN carts.total_sales ELSE 0 END) AS current_month_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 1 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_month_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 2 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_2_months_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) = MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) THEN carts.total_sales ELSE 0 END) AS last_3_months_sales'),
                DB::raw('SUM(CASE WHEN MONTH(carts.receipt_date) >= MONTH(DATE_SUB(NOW(), INTERVAL 3 MONTH)) THEN carts.total_sales ELSE 0 END) AS total_sales')
            )
            ->join('salespersons', 'salespersons.id', '=', 'carts.salesperson_id')
            ->join('users', 'users.id', '=', 'salespersons.user_id')
            ->where('carts.state', '=', 'Completed')
            ->where('carts.receipt_date', '>=', $startDate)
            ->where('salespersons.id', $salespersonId)
            ->groupBy('salespersons.id', 'salespersons.description', 'user_id', 'users.name')
            ->get();

        return $sales;
    }
	  
}
