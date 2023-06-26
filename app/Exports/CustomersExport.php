<?php

namespace App\Exports;

use App\Enums\ModeOfPayment;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Municipality;
use Carbon\Carbon;
use Illuminate\Contracts\Support\Responsable;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCalculatedFormulas;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CustomersExport implements FromQuery, Responsable, WithCalculatedFormulas, WithColumnFormatting, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    use Exportable;

    public $search, $category, $modeOfPayment, $municipality, $accountType;

    public function __construct()
    {
        $this->fileName = $this->getFileName();
    }

    private function getFileName(): string
    {
        return 'Customers for ' . Carbon::today()->format('F j, Y') . '.xlsx';
    }

    public function forSearch(?string $search)
    {
        $this->search = $search;
        return $this;
    }

    public function forCategory(?string $category)
    {
        $this->category = $category;
        return $this;
    }

    public function forMunicipality(?string $municipality)
    {
        $this->municipality = $municipality;
        return $this;
    }

    public function forAccountType(?string $accountType)
    {
        $this->accountType = $accountType;
        return $this;
    }

    public function forModeOfPayment(?string $modeOfPayment)
    {
        $this->modeOfPayment = $modeOfPayment;
        return $this;
    }

    public function columnFormats(): array
    {
        return [
            'K' => NumberFormat::FORMAT_NUMBER_COMMA_SEPARATED2,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            'A1:L1' => ['alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]],
            'G:J' => ['alignment' => ['horizontal' => Alignment::VERTICAL_CENTER]],
            'K' => ['alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]]
        ];
    }

    /**
     * Prepare the customer model for querying.
     *
     * @return void
     */
    public function query()
    {
        return Customer::searchCustomers($this->search)
            ->when(CustomerCategory::where('id', $this->category)->exists(), function ($query) {
                $query->where('customer_category_id', $this->category);
            })->when(Municipality::where('id', $this->municipality)->exists(), function ($query) {
                $query->where('municipality_id', $this->municipality);
            })->when($this->accountType == 'isKeyAccount', function ($query) {
                $query->where('is_key_account', 1);
            })->when($this->accountType == 'isLocalAccount', function ($query) {
                $query->where('is_key_account', 0);
            })->when(in_array($this->modeOfPayment, ModeOfPayment::getValues()), function ($query) {
                $query->where('mode_of_payment', $this->modeOfPayment);
            })->orderBy('company');
    }

    /**
     * Set the headings of excel file.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Company',
            'Customer Category',
            'Details',
            'Address',
            'Contact Number',
            'Email',
            'Tin',
            'Mode of Payment',
            'Credit Limit'
        ];
    }

    /**
     * @var \App\Models\Customer $customer
     *
     * @return array
     */
    public function map($customer): array
    {
        $municipality = $customer->municipality ? $customer->municipality->name : '';
        $barangay = $customer->barangay ? $customer->barangay->name : '';
        $street = $customer->street ? $customer->street : '';

        $address = $street . ' ' . $municipality . ' ' . $barangay;


        return [
            $customer->id,
            $customer->name,
            $customer->company,
            $customer->customerCategory ? $customer->customerCategory->category : '',
            $customer->details,
            $address,
            $customer->contact_number,
            $customer->email,
            $customer->tin,
            $customer->mode_of_payment,
            $customer->credit_limit ? $customer->credit_limit : '0',
        ];
    }
}
