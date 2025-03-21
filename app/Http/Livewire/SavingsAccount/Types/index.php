<?php

namespace App\Http\Livewire\SavingsAccount\Types;

use App\Models\SavingsAccountType; 
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;
    public $type_id;
    public $type_name;
    public $interest_rate;
    public $minimum_balance;
    public $other_features;
    public $isOpen = false;
    public $isEdit = false;
    
    protected function rules()
    {
        return [
            'type_name' => 'required|string|max:255',
            'interest_rate' => 'required|numeric|min:0',
            'minimum_balance' => 'required|numeric|min:0',
            'other_features' => 'nullable|string',
        ];
    }

    public function openModal()
    {
        $this->isOpen = true;
        $this->isEdit = false;
        $this->resetForm();
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->type_id = null;
        $this->type_name = '';
        $this->interest_rate = 0;
        $this->minimum_balance = 0;
        $this->other_features = '';
        $this->resetErrorBag();
    }

    public function store()
    {
        $this->validate();

        SavingsAccountType::create([
            'type_name' => $this->type_name,
            'interest_rate' => $this->interest_rate,
            'minimum_balance' => $this->minimum_balance,
            'other_features' => $this->other_features,
        ]);

        $this->closeModal();
        $this->alert('success', 'Savings Account Type created successfully!');
    }

    public function edit($id)
    {
        $savingsAccountType = SavingsAccountType::findOrFail($id);
        
        $this->type_id = $savingsAccountType->type_id;
        $this->type_name = $savingsAccountType->type_name;
        $this->interest_rate = $savingsAccountType->interest_rate;
        $this->minimum_balance = $savingsAccountType->minimum_balance;
        $this->other_features = $savingsAccountType->other_features;
        
        $this->isEdit = true;
        $this->isOpen = true;
    }

    public function update()
    {
        $this->validate();

        $savingsAccountType = SavingsAccountType::findOrFail($this->type_id);
        $savingsAccountType->update([
            'type_name' => $this->type_name,
            'interest_rate' => $this->interest_rate,
            'minimum_balance' => $this->minimum_balance,
            'other_features' => $this->other_features,
        ]);

        $this->closeModal();
        $this->alert('success', 'Savings Account Type updated successfully!');
    }

    public function delete($id)
    {
        SavingsAccountType::findOrFail($id)->delete();
        $this->alert('success', 'Savings Account Type deleted successfully!');
    }

    public function render()
    {
        return view('livewire.savings-account.types.index', [
			'savingsAccountTypes' => SavingsAccountType::where('type_name', 'like', '%' . $this->search . '%')
				->orderBy('type_name')
				->paginate(10)
		]);
    }
}
