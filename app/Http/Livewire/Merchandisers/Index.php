<?php

namespace App\Http\Livewire\Merchandisers;

use App\Models\Merchandiser;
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
            'deleteMerchandiser'
        ];
    }

    public function delete(Merchandiser $merchandiser)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Merchandiser',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteMerchandiser',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['merchandiser' => $merchandiser->id]
        ]);
    }

    public function deleteMerchandiser($data)
    {
        if ($merchandiser = Merchandiser::find(Arr::get($data, 'data.merchandiser'))) {
            $merchandiser->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The merchandiser has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $merchandisers = Merchandiser::searchMerchandisers($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.merchandisers.index', compact('merchandisers'));
    }
}
