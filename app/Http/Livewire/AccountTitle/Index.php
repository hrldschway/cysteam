<?php

namespace App\Http\Livewire\AccountTitle;

use App\Models\AccountTitle;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'deleteAccountTitle'
        ];
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function delete(AccountTitle $accountTitle)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Account Title',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteAccountTitle',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['accountTitle' => $accountTitle->id]
        ]);
    }

    public function deleteAccountTitle($data)
    {
        if ($accountTitle = AccountTitle::find(Arr::get($data, 'data.accountTitle'))) {
            $accountTitle->delete();

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The account title has been deleted.',
            ]);
        }
    }
    
    public function render()
    {
        $accountTitles = AccountTitle::searchAccountTitles($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.account-title.index', 
            compact('accountTitles'));
    }
}
