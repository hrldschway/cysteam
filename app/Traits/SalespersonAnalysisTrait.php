<?php

namespace App\Traits;

use App\Models\Customer;
use App\Models\Item;

trait SalespersonAnalysisTrait
{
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

    public function itemsSalesComparison($currentYear, $currentMonth, $lastMonth, $last2Month, $salespersonId)
    {
        $items = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($currentMonth))), $salespersonId])
            ->get();

        $lastMonthSales = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($lastMonth))), $salespersonId])
            ->get();

        $last2MonthSales = Item::selectRaw('items.id, items.name, IFNULL(NULLIF(
            (
                SELECT SUM(quantity) FROM cart_items
                INNER JOIN carts ON carts.id = cart_items.cart_id 
                WHERE cart_items.item_id = items.id AND YEAR(cart_items.receipt_date) = ? AND MONTH(cart_items.receipt_date) = ? AND carts.salesperson_id = ?
            )
            ,0),0) AS quantity_sold', [intval(date('Y', strtotime($currentYear))), intval(date('m', strtotime($last2Month))), $salespersonId])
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
        }

        return $consolidatedItems;
    }

    public function weeklyItemActivities(
        $currentYear,
        $currentMonth,
        $firstWeek,
        $secondWeek,
        $thirdWeek,
        $fourthWeek,
        $fifthWeek,
        $salespersonId
    ) {
        $firstWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw('IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold', [$currentYear, intval(date('m', strtotime($currentMonth))), $firstWeek, $salespersonId])
            ->get();

        $secondWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw('IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold', [$currentYear, intval(date('m', strtotime($currentMonth))), $secondWeek, $salespersonId])
            ->get();

        $thirdWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw('IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold', [$currentYear, intval(date('m', strtotime($currentMonth))), $thirdWeek, $salespersonId])
            ->get();

        $fourthWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw('IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold', [$currentYear, intval(date('m', strtotime($currentMonth))), $fourthWeek, $salespersonId])
            ->get();

        $fifthWeekActivities = Item::select('items.id', 'items.name')
            ->selectRaw('IFNULL(NULLIF(
                (SELECT SUM(quantity) FROM cart_items
                    INNER JOIN carts ON carts.id = cart_items.cart_id
                    WHERE cart_items.item_id = items.id
                    AND YEAR(cart_items.receipt_date) = ?
                    AND MONTH(cart_items.receipt_date) = ?
                    AND WEEK(cart_items.receipt_date) = ?
                    AND carts.salesperson_id = ?
                    AND carts.state = "Completed"
                ),0),0) AS quantity_sold', [$currentYear, intval(date('m', strtotime($currentMonth))), $fifthWeek, $salespersonId])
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
            $weeklyItemActivities[$item->id]['fifthWeek'] = $item->quantity_sold;
        }

        return $weeklyItemActivities;
    }
}