<?php

namespace App\Http\Livewire\Supplier;

use App\Enums\ManagerCodeUsageType;
use App\Enums\Principal;
use App\Models\ManagerCode;
use App\Models\Supplier;
use App\Traits\ManagerCode\GenerateManagerCodeUsageTrait;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination, GenerateManagerCodeUsageTrait;

    public $selectedStatus = Principal::PRINCIPAL;
    
    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteSupplier'
        ];
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function confirmDeleteSupplier(int $supplierId)
    {
        $supplier = Supplier::find($supplierId);
        $this->dispatchBrowserEvent('delete-supplier-password-input', compact('supplier'));
    }

    public function deleteSupplier(Supplier $supplier, $managerCode)
    {
        $supplier->delete();
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The supplier was successfully deleted.',
        ]);
    }

    public function validateUserPassword(int $supplierId, $attributes = [])
    {
        $validator = Validator::make($attributes, [
            'password' => ['required', function ($attr, $value, $fail) {
                if (!Hash::check($value, object_get(auth()->user(), 'password'))) {
                    $fail('Incorrect password. Please try again.');
                }
            }],
        ], [
            'password.required' => 'Enter your password.',
        ]);
        return $validator->errors()->first();
    }

    public function validateManagerCode($supplierId, $data)
    {
        $supplier = Supplier::find($supplierId);

        $managerCode = ManagerCode::where('code', $data['manager_code'])->first();

        // If code does not exist
        if (! $managerCode) {
            return 'Invalid manager code.';
        }

        // If code is already used
        if ($managerCode->is_used) {
            return 'This manager code has already been used.';
        }

        // If code is expired
        if ($managerCode->expires_at <= now()) {
            return 'This manager code has expired.';
        }

        // If everything is valid, proceed with any custom logic
        $this->generateManagerCodeUsage($supplier, $managerCode, ManagerCodeUsageType::DELETE);

        return null; // Validation passed
    }

    public function render()
    {
        $suppliers = Supplier::searchSuppliers($this->search)
            ->when($this->selectedStatus == Principal::PRINCIPAL, function($query){
                $query->where('is_principal', true);
            })->orderByDesc('created_at')->paginate();

        return view('livewire.supplier.index', compact('suppliers'));
    }
}
