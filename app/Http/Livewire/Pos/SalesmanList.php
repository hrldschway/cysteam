<?php

namespace App\Http\Livewire\Pos;

use App\Models\Booking;
use App\Models\User;
use Livewire\Component;

class SalesmanList extends Component
{
    public $modelId;

    public $modelName;

    public $search;
    
    public $salesmanId = null;

    public function updatedSalesmanId($value)
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId);

        if(User::whereId($value)->exists()) {
            $model->salesman_id = $value;
            $model->save();
    
            $this->emit('attachSalesman', 'Salesman was attached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        } else {
            $model->salesman_id = null;
            $model->save();
            
            $this->emit('attachSalesman', 'Salesman was detached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        }
    }

    public function mount($modelId, $modelName)
    {
        $this->modelId = $modelId;
        $this->modelName = $modelName;
        request()->salesmanId && $this->salesmanId = request()->salesmanId;

        $booking = Booking::find($this->modelId);
        if ($booking->salesman) {
            request()->salesmanId && $this->salesmanId = $booking->salesman_id;
        }
    }

    public function render()
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId); 

        if(User::whereId($this->salesmanId)->exists()) {
            $model->salesman_id = $this->salesmanId;
            $model->save();
        }

        $salespersons = User::select('id', 'name')->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->whereHas('roles', function ($query) {
                $query->where('name', '!=', 'Super Admin');
            })->orWhereDoesntHave('roles')->orderBy('name')->get();

        return view('livewire.pos.salesman-list', compact('model', 'salespersons'));
    }
}
