<?php

namespace App\Http\Livewire\AlertMessage;

use Illuminate\Support\Facades\Cookie;
use Livewire\Component;

class Index extends Component
{
    public $displayAlert;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh'
        ];
    }

    public function mount()
    {
        $cookieValue = Cookie::get('alertDisplay');
        if ($cookieValue != null) {
            $this->displayAlert = $cookieValue;
        }
    }

    public function close()
    {
        $this->displayAlert = 'hide';
        $expiration = 60;
        Cookie::queue('alertDisplay', $this->displayAlert, $expiration);
    }

    public function render()
    {
        return view('livewire.alert-message.index');
    }
}
