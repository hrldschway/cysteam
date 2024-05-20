<?php

namespace App\Http\Livewire\AlertMessage;

use Livewire\Component;

class Index extends Component
{
    public $displayAlert = true;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function close()
    {
        $this->displayAlert = false;
    }

    public function render()
    {
        return view('livewire.alert-message.index');
    }
}
