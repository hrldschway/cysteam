<?php

namespace App\Http\Livewire\Merchandisers\Customers;

use App\Models\Merchandiser;
use App\Models\MerchandiserCustomer;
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
    public $merchandiser;

    public function mount($merchandiserId)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
    }

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteMerchandiserCustomer'
        ];
    }

    public function delete(MerchandiserCustomer $merchandiserCustomer)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Merchandiser Customer',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiserCustomer',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiserCustomer' => $merchandiserCustomer->id]
        ]);
    }

    public function deleteMerchandiserCustomer($data)
    {
        if ($merchandiserCustomer = MerchandiserCustomer::find(Arr::get($data, 'data.merchandiserCustomer'))) {
            $merchandiserCustomer->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser customer has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $merchandiserCustomers = $this->merchandiser->merchandiserCustomers()
            ->searchMerchandiserCustomers($this->search)->orderByDesc('id')->paginate();

        return view('livewire.merchandisers.customers.index', compact('merchandiserCustomers'));
    }
}
