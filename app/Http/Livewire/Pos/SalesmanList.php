<?php

namespace App\Http\Livewire\Pos;

use App\Models\Booking;
use App\Models\Salesperson;
use Livewire\Component;

class SalesmanList extends Component
{
    public $modelId;

    public $modelName;

    public $search;
    
    public $salespersonId = null;

    public function updatedSalespersonId($value)
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId);

        if(Salesperson::whereId($value)->exists()) {
            $model->salesperson_id = $value;
            $model->save();
    
            $this->emit('attachSalesman', 'Salesperson was attached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        } else {
            $model->salesperson_id = null;
            $model->save();
            
            $this->emit('attachSalesman', 'Salesperson was detached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        }
    }

    public function mount($modelId, $modelName)
    {
        $this->modelId = $modelId;
        $this->modelName = $modelName;
        request()->salespersonId && $this->salespersonId = request()->salespersonId;

        $booking = Booking::find($this->modelId);
        if ($booking->salesperson) {
            request()->salespersonId && $this->salespersonId = $booking->salesperson_id;
        }
    }

    public function render()
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId); 

        if(Salesperson::whereId($this->salespersonId)->exists()) {
            $model->salesperson_id = $this->salespersonId;
            $model->save();
        }
        $salespersons = Salesperson::whereHas('user', function ($query) {
            $query->where('is_suspended', false)
                ->where('name', 'LIKE', '%' . $this->search . '%')->select('name');
        })->get();

        return view('livewire.pos.salesman-list', compact('model', 'salespersons'));
    }
}
