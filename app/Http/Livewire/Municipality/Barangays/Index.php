<?php

namespace App\Http\Livewire\Municipality\Barangays;

use App\Models\Barangay;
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
    public $municipality;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteBarangay'
        ];
    }

    public function mount($municipalityId)
    {
        $this->municipality = Municipality::find($municipalityId);
    }

    public function delete(Barangay $barangay)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Barangay',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBarangay',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['barangay' => $barangay->id]
        ]);
    }

    public function deleteBarangay($data)
    {
        if ($barangay = Barangay::find(Arr::get($data, 'data.barangay'))) {
            $barangay->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The barangay has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $barangays = $this->municipality->barangays()
            ->searchBarangays($this->search)
                ->orderByDesc('id')->paginate();

        return view('livewire.municipality.barangays.index', 
            compact('barangays'));
    }
}
