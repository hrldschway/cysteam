<?php

namespace App\Http\Livewire\Suppliers;

use App\Models\Supplier;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SupplierUserForm extends ModalComponent
{
    use LivewireAlert;

    public $supplierId, $userId;

    protected function rules()
    {
        return [
            'userId' => ['required', 'exists:users,id', function ($attr, $val, $fail) {
                if ($isUserAlreadyAttached = DB::table('supplier_user')
                    ->where('user_id', $val)
                    ->where('supplier_id', $this->supplierId)
                    ->exists()
                ) {
                    $fail('The user is already attached. Select another.');
                }
            }]
        ];
    }

    protected function messages()
    {
        return [
            'userId.required' => 'Please choose a user.'
        ];
    }

    public function save()
    {
        $this->validate();
        if ($supplier = Supplier::find($this->supplierId)) {
            $supplier->users()->attach([$this->userId]);
            $this->emitTo('suppliers.supplier-user-index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => '2000',
                'toast' => false,
                'text' => 'User has been attached.',
            ]);
            $this->closeModal();
        }
    }

    public function mount($supplierId)
    {
        $this->supplierId = $supplierId;
    }

    public function render()
    {
        return view('livewire.suppliers.supplier-user-form');
    }
}
