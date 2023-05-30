<?php

namespace App\Http\Livewire\Salespersons\TargetSales;

use App\Models\SalespersonTargetSale;
use Carbon\Carbon;
use Illuminate\Validation\Rule;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salespersonTargetSale;
    public $selectedSalespersonName;
    public $salesperson_id, $month, $target_amount;
    public $oldMonth;

    public function rules()
    {
        return [
            'salesperson_id' => ['bail', 'required', 'exists:salespersons,id'],
            'month' => ['required',
                Rule::unique('salesperson_target_sales')->where(function ($query) {
                    $query->where('month', $this->month)
                        ->where('salesperson_id', $this->salesperson_id);
                })->ignore($this->salespersonTargetSale->id, 'id'),
            ],
            'target_amount' => ['bail', 'required', 'numeric'],
        ];
    }

    public function mount($salespersonTargetSaleId = null)
    {
        $this->salespersonTargetSale = 
            SalespersonTargetSale::findOrNew($salespersonTargetSaleId);

        if ($this->salespersonTargetSale->id) {
            $this->selectedSalespersonName = $this->salespersonTargetSale->salesperson->user->name;
            $this->oldMonth = Carbon::parse($this->salespersonTargetSale->month)->format('F, Y');
            $this->salesperson_id = $this->salespersonTargetSale->salesperson_id;
            $this->month = $this->salespersonTargetSale->month;
            $this->target_amount = $this->salespersonTargetSale->target_amount;
        }
    }

    public function updatedMonth($value)
    {
        $inputDate = Carbon::parse($value)->format('m-Y');
        $date = Carbon::createFromFormat('m-Y', $inputDate)->startOfMonth();
        $this->month = $date->format('Y-m-d');
    }

    public function save()
    {
        $this->validate();
        
        $statusMessage = 'Salesperson target sale has been created.';
        if ($this->salespersonTargetSale->id) {
            $statusMessage = 'Salesperson target sale has been updated.';
        }

        $this->salespersonTargetSale->salesperson_id = $this->salesperson_id;
        $this->salespersonTargetSale->month = $this->month;
        $this->salespersonTargetSale->target_amount = $this->target_amount;
        $this->salespersonTargetSale->save();

        $this->closeModal();
        $this->emitTo('salespersons.target-sales.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.salespersons.target-sales.form');
    }
}
