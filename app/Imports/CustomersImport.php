<?php

namespace App\Imports;

use App\Enums\ModeOfPayment;
use App\Models\Barangay;
use App\Models\Customer;
use App\Models\CustomerCategory;
use App\Models\Municipality;
use BenSampo\Enum\Rules\EnumValue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class CustomersImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

    public function model(array $row)
    {
        $customerCategory = CustomerCategory::whereCategory($row['customer_category'])->first();

        if(!$customerCategory) {
            $customerCategory = new CustomerCategory();
            $customerCategory->category = $row['customer_category'];
            $customerCategory->save();
        }

        $row['customer_category_id'] = $customerCategory->id;

        $municipality = Municipality::whereName($row['municipality'])->first();

        if(!$municipality) {
            $municipality = new Municipality();
            $municipality->name = $row['municipality'];
            $municipality->save();
        }

        $row['municipality_id'] = $municipality->id;

        $barangay = Barangay::whereName($row['barangay'])->first();
        
        if(!$barangay && $row['barangay']) {
            $barangay = new Barangay();
            $barangay->municipality_id = $row['municipality_id'];
            $barangay->name = $row['barangay'];
            $barangay->save();
        }

        $row['barangay_id'] = object_get($barangay, 'id', null);

        $row['personnel_name'] = $row['personnel_nameextension_name'];

        $row['extension_name'] = $row['personnel_nameextension_name'];

        $customer = Customer::find($row['id']);

        return $customer ? $customer->fill($row) : new Customer($row);
    }

    public function rules(): array
    {
        return [
            '*.id' => ['nullable', 'exists:customers,id'],
            '*.company' => ['required'],
            '*.personnel_nameextension_name' => ['nullable'],
            '*.customer_category' => ['nullable'],
            '*.details' => ['nullable'],
            '*.street' => ['nullable'],
            '*.municipality' => ['nullable'],
            '*.barangay' => ['nullable'],
            '*.contact_number' => ['nullable'],
            '*.email' => ['nullable', 'email'],
            '*.tin' => ['nullable'],
            '*.mode_of_payment' => ['required', new EnumValue(ModeOfPayment::class)],
            '*.credit_limit' => ['nullable']
        ];
    }
}
