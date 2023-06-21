<?php

namespace App\Http\Livewire\Municipality;

use App\Models\Municipality;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMunicipality'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(Municipality $municipality)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Municipality',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMunicipality',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['municipality' => $municipality->id]
        ]);
    }

    public function deleteMunicipality($data)
    {
        if ($municipality = Municipality::find(Arr::get($data, 'data.municipality'))) {
            $municipality->delete();

            foreach ($municipality->barangays as $barangay) {
                $barangay->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The municipality has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $municipalities = Municipality::searchMunicipalities($this->search)
            ->orderByDesc('id')->paginate(15);

        return view('livewire.municipality.index', 
            compact('municipalities'));
    }
}
