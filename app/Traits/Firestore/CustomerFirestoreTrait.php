<?php

namespace App\Traits\Firestore;

use App\Models\Customer;
use App\Models\CustomerSalesperson;
use App\Models\Salesperson;
use App\Models\SyncFirestore;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait CustomerFirestoreTrait
{
    protected function mapCustomerAttributes(Customer $customer, int $customerSalespersonId = null): array
    {
        $salespersonUser = User::select('id', 'name')
            ->where(
                'id',
                Salesperson::select('user_id')
                    ->where('id', $customerSalespersonId)
                    ->pluck('user_id')->first()
            )->first();
        return [
            'id' => ['integerValue' => $customer->id],
            'name' => ['stringValue' => object_get($customer, 'name') ?? object_get($customer, 'company', '')],
            'query_name' => ['stringValue' => Str::lower(trim(object_get($customer, 'name', '')))],
            'email' => ['stringValue' => object_get($customer, 'email', '')],
            'contact_number' => ['stringValue' => object_get($customer, 'contact_number', '')],
            'credit_limit' => ['doubleValue' => object_get($customer, 'credit_limit', 0)],
            'salesperson' => ['stringValue' => object_get($salespersonUser, 'name', '')],
            'salesperson_user_id' => ['integerValue' => object_get($salespersonUser, 'id', 0)],
            'points' => ['doubleValue' => object_get($customer, 'points', 0)]
        ];
    }

    protected function patchCustomerInFirestore(Customer $customer, string $path, ?int $customerSalespersonId = null)
    {
        $customerFirestoreData = $this->mapCustomerAttributes($customer, $customerSalespersonId);
        $this->firebaseService->patchDocument($path, $customer->id, $customerFirestoreData);
    }

    protected function deleteCustomerInFirestore(Customer $customer, string $path)
    {
        $this->firebaseService->deleteDocument($path, $customer->id);
    }

    protected function getSourceCustomer(SyncFirestore $syncFirestore)
    {
        switch ($syncFirestore->source_type) {
            case CustomerSalesperson::class:
                return Customer::find($syncFirestore->source->customer_id);
                break;
            case Customer::class:
                return $syncFirestore->source;
                break;
        }
    }

    public function syncCustomerInFirestore(SyncFirestore $syncFirestore, string $path)
    {
        if (!$path) {
            return;
        }
        try {
            DB::beginTransaction();
            $customerSalespersonId = object_get($syncFirestore->source, 'salesperson_id');
            $sourceCustomer = $this->getSourceCustomer($syncFirestore);
            if ($syncFirestore->event === 'create' || $syncFirestore->event === 'update') {
                $this->patchCustomerInFirestore($sourceCustomer, $path, $customerSalespersonId);
            } else {
                $this->deleteCustomerInFirestore($sourceCustomer, $path, $customerSalespersonId);
            }
            $syncFirestore->is_sync = true;
            $syncFirestore->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }
}
