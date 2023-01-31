<?php

namespace App\Http\Livewire\Areas;

use App\Models\Area;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;
    use LivewireAlert;

    public $search;

    public function getListeners()
    {
        return [
            'refresh',
            'deleteArea'
        ];
    }

    public function refresh()
    {
        $refresh;
    }

    public function confirm(Area $area)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'title' => 'Delete Area?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'reverseButtons' => true,
            'onConfirmed' => 'deleteArea',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'data' => ['area' => $area->id]
        ]);
    }

    public function deleteArea($data)
    {
        if ($area = Area::find(Arr::get($data, 'data.area'))) {
            $area->delete();
            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The area has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $areas = Area::searchAreas($this->search)->latest()->paginate();

        return view('livewire.areas.index', compact('areas'));
    }
}
