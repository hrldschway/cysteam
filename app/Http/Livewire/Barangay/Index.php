<?php

namespace App\Http\Livewire\Barangay;

use App\Models\Barangay;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteBarangay'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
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
        $barangays = Barangay::searchBarangays($this->search)
            ->orderBy('name')->paginate();

        return view('livewire.barangay.index', 
            compact('barangays'));
    }
}
