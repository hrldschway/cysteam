<?php

namespace App\Http\Livewire\Salespersons;

use App\Models\Salesperson;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $salesperson;

    protected function rules()
    {
        return [
            'salesperson.user_id' => ['bail', 'required', 'exists:users,id'],
            'salesperson.description' => ['bail', 'required'],
            'salesperson.use_salesperson_discount' => ['bail', 'boolean'],
            'salesperson.is_for_booking' => ['bail', 'boolean']
        ];
    }

    public function mount($salespersonId = null)
    {
        $this->salesperson = Salesperson::findOrNew($salespersonId);
    }

    public function save()
    {
        try {
            DB::beginTransaction();
            $this->validate();
            $statusMessage = 'The salesperson has been created.';
            if ($this->salesperson->id) {
                $statusMessage = 'The salesperson has been updated.';
            }
            $this->salesperson->save();
            DB::commit();

            $this->closeModal();
            $this->emitTo('salespersons.index', 'refresh');
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => $statusMessage,
            ]);
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }
    }

    public function render()
    {
        return view('livewire.salespersons.form');
    }
}
