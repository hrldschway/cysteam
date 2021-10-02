<?php

namespace App\Exports;

use App\Enums\CartState;
use App\Models\Customer;
use App\Models\CustomerCategory;
use Illuminate\Contracts\Support\Responsable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Throwable;

class SalesByCustomerCategoryExport implements FromCollection, Responsable, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    private Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    private $fileName = 'sales-by-customer-category.xlsx';

    public function collection()
    {
        try {
            $customerCategories = Customer::select('id', 'customer_category_id')
            ->get()->groupBy('customer_category_id');
        
            $categories = collect();
            foreach($customerCategories as $customerCategoryId => $customerCategory) {
                $selectedCustomerCategory = CustomerCategory::where('id', $customerCategoryId)->first();

                $totalSales = 0;

                foreach($customerCategory as $customer) {
                    $totalSales += $customer->customerCarts()
                        ->where('state', CartState::COMPLETED)
                        ->when($this->request->filter == 'range', function ($query) {
                            $query->whereDate('receipt_date', '>=' , $this->request->start)
                                    ->whereDate('receipt_date', '<=' , $this->request->end);
                        })->when($this->request->filter == 'today', function ($query) {
                            $query->whereDate('receipt_date', now());
                        })->sum('gross_profit');
                }

                $categories->push([
                    'id' => $customerCategoryId,
                    'name' => object_get($selectedCustomerCategory, 'category', 'None'),
                    'sales' => $totalSales,
                ]);
            }
            
            $filtered = $categories;

            if($this->request->sortBy == 'highest') {
                $sorted = $filtered->sortByDesc('sales');
            } elseif($this->request->sortBy) {
                $sorted = $filtered->sortBy('sales');
            } else {
                $sorted = $filtered->sortBy('name');
            }

            return $sorted->values();
        } catch(Throwable $th) {
            Log::info($th);
        }

    }

    public function headings(): array
    {
        return [
            'Customer Category',
            'Total Sales',
        ];
    }

    /**
     * @var \App\Models\Customer $customer
     *
     * @return array
     */
    public function map($customer): array
    {
        return [
            $customer['name'],
            $customer['sales'],
        ];
    }
}
