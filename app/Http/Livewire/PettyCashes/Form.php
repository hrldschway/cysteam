<?php

namespace App\Http\Livewire\PettyCashes;

use App\Models\PettyCash;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $pettyCash;
    public $employeeName;

    protected function rules()
    {       
        return [
            'pettyCash.employee_id' => ['bail', 
                'required',
                'exists:employees,id',
                function ($attribute, $value, $fail) {
                    $exists = PettyCash::where('employee_id', $this->pettyCash->employee_id)
                        ->where('id', '!=', $this->pettyCash->id)
                        ->exists();
                    if ($exists) $fail('The employee is already have petty cash.');
                }
            ],
            'pettyCash.amount' => ['bail', 'required', 'numeric', 'gt:0'],
            'pettyCash.purpose' => ['bail', 'required']
        ];
    }

    public function mount($pettyCashId = null)
    {
        $this->pettyCash = PettyCash::findOrNew($pettyCashId);

        if ($this->pettyCash->id) {
            $this->employeeName = $this->pettyCash->employee->full_name;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->pettyCash->id ? 
        'The petty cash was successfully updated.' : 
        'The petty cash was successfully created.';
        
        $this->pettyCash->save();

        $this->closeModal();
        $this->emitTo('petty-cashes.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.petty-cashes.form');
    }
}
