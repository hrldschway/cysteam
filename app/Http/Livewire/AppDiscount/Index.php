<?php

namespace App\Http\Livewire\AppDiscount;

use App\Models\AppDiscount;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme  = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteAppDiscount'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(AppDiscount $appDiscount)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete App Discount',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAppDiscount',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['appDiscount' => $appDiscount->id]
        ]);
    }

    public function deleteAppDiscount($data)
    {
        if ($appDiscount = AppDiscount::find(Arr::get($data, 'data.appDiscount'))) {
            $appDiscount->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The app discount has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $appDiscounts = AppDiscount::searchAppDiscounts($this->search)
            ->orderBy('name')->paginate();

        return view('livewire.app-discount.index', 
            compact('appDiscounts'));
    }
}
