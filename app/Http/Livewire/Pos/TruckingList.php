<?php

namespace App\Http\Livewire\Pos;

use App\Models\Trucking;
use Livewire\Component;

class TruckingList extends Component
{
    public $modelId;

    public $modelName;

    public $search;
    
    public $truckingId = null;

    public function updatedTruckingId($value)
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId);

        if(Trucking::whereId($value)->exists()) {
            $model->trucking_id = $value;
            $model->save();
    
            $this->emit('attachTrucking', 'The trucking was attached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        } else {
            $model->trucking_id = null;
            $model->save();
            
            $this->emit('attachTrucking', 'The trucking was detached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($model))) . '.');
        }
    }

    public function mount($modelId, $modelName)
    {
        $this->modelId = $modelId;
        $this->modelName = $modelName;
        request()->truckingId && $this->truckingId = request()->truckingId;
    }

    public function render()
    {
        $model = ("App\\Models\\{$this->modelName}")::find($this->modelId); 

        if(Trucking::whereId($this->truckingId)->exists()) {
            $model->trucking_id = $this->truckingId;
            $model->save();
        }

        $truckings = Trucking::select('id', 'name')->when($this->search, function($query) {
                $query->where('name', 'LIKE', '%' . $this->search . '%');
            })->orderBy('name')->get();
            
        return view('livewire.pos.trucking-list', compact('model', 'truckings'));
    }
}
