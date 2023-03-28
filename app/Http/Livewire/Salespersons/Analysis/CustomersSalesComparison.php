<?php

namespace App\Http\Livewire\Salespersons\Analysis;

use App\Models\Customer;
use App\Models\Salesperson;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class CustomersSalesComparison extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $salesperson;
    public $currentYear, $currentMonth, $pastMonth1, $pastMonth2;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);

        $this->currentYear = date('Y');
        $this->currentMonth = date('Y-m');
        $this->pastMonth1 = date('Y-m', strtotime('-1 month'));
        $this->pastMonth2 = date('Y-m', strtotime('-2 months'));
    }

    public function render()
    {
        $customers = Customer::select('customers.id', 'customers.name')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ?
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->currentMonth))), $this->salesperson->id]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->currentMonth))), $this->salesperson->id]
            )
            ->where('customer_salesperson.salesperson_id', '=', $this->salesperson->id)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $pastMonth1Sales = Customer::select('customers.id', 'customers.name')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? 
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth1))), $this->salesperson->id]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth1))), $this->salesperson->id]
            )
            ->where('customer_salesperson.salesperson_id', '=', $this->salesperson->id)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $pastMonth2Sales = Customer::select('customers.id', 'customers.name')
            ->selectRaw(
                "(SELECT COUNT(1) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? AND MONTH(carts.receipt_date) = ? 
                AND carts.salesperson_id = ? AND carts.customer_id = customers.id) as recurring_purchase_order",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth2))), $this->salesperson->id]
            )
            ->selectRaw(
                "IFNULL(NULLIF((SELECT SUM(carts.total_sales) FROM carts WHERE carts.state = 'Completed' AND YEAR(carts.receipt_date) = ? 
                AND MONTH(carts.receipt_date) = ? AND carts.salesperson_id = ? AND carts.customer_id = customers.id),0),0) as total_sales",
                [intval(date('Y', strtotime($this->currentYear))), intval(date('m', strtotime($this->pastMonth2))), $this->salesperson->id]
            )
            ->where('customer_salesperson.salesperson_id', '=', $this->salesperson->id)
            ->join('customer_salesperson', 'customers.id', '=', 'customer_salesperson.customer_id')
            ->orderBy('customers.name')
            ->get();

        $consolidatedCustomers = [];

        foreach ($customers as $customer) {
            $consolidatedCustomers[$customer->id]['id'] = $customer->id;
            $consolidatedCustomers[$customer->id]['name'] = $customer->name;
            $consolidatedCustomers[$customer->id]['currentMonth'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['currentMonthTotalSales'] = $customer->total_sales;
        }

        foreach ($pastMonth1Sales as $customer) {
            $consolidatedCustomers[$customer->id]['pastMonth'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['pastMonthTotalSales'] = $customer->total_sales;
        }

        foreach ($pastMonth2Sales as $customer) {
            $consolidatedCustomers[$customer->id]['past2Month'] = $customer->recurring_purchase_order;
            $consolidatedCustomers[$customer->id]['past2MonthTotalSales'] = $customer->total_sales;
        }

        return view(
            'livewire.salespersons.analysis.customers-sales-comparison',
            compact('consolidatedCustomers')
        );
    }
}
