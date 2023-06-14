<?php

namespace App\Http\Livewire\Salespersons;

use App\Models\Salesperson;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Settings extends Component
{
    use LivewireAlert;

    public $salesperson;
    public $is_salesperson_customers, $is_salesperson_items;

    public function mount($salespersonId)
    {
        $this->salesperson = Salesperson::find($salespersonId);
        $this->is_salesperson_customers = $this->salesperson->is_salesperson_customers;
        $this->is_salesperson_items = $this->salesperson->is_salesperson_items;
    }

    public function updatedIsSalespersonCustomers($value)
    {
        $statusMessage = ($value == 1) ? 'Salesperson customers have been enabled.' : 
            'Salesperson customers have been disabled.';

        $this->salesperson->is_salesperson_customers = $value;
        $this->salesperson->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function updatedIsSalespersonItems($value)
    {
        $statusMessage = ($value == 1) ? 'Salesperson items have been enabled.' : 
            'Salesperson items have been disabled.';

        $this->salesperson->is_salesperson_items = $value;
        $this->salesperson->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.salespersons.settings');
    }
}
