<?php

namespace App\Http\Livewire\ManagerCodes;

use App\Models\ManagerCode;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
        ];
    }

    public function copyToClipboard($code)
    {
        // Emit an event to the browser to handle the clipboard operation
        $this->dispatchBrowserEvent('copy-to-clipboard', ['code' => $code]);
    }


    public function getManagerCodes()
    {
        return ManagerCode::with('creator')
            ->orderBy('created_at', 'desc')
            ->paginate();
    }

    public function refresh()
    {
        $this->getManagerCodes();
    }

    public function render()
    {
        $managerCodes = $this->getManagerCodes();

        return view('livewire.manager-codes.index', 
            compact(
                'managerCodes'
            )
        );
    }
}
