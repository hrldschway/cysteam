<?php

namespace App\Http\Livewire\Merchandisers\Customers;

use App\Models\Merchandiser;
use App\Models\MerchandiserCustomer;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DateForm extends ModalComponent
{
    use LivewireAlert;

    public $merchandiser;
    public $merchandiserCustomer;
    public $last_visit_at;

    protected function rules()
    {
        return [
            'last_visit_at' => ['bail', 'required', 'date']
        ];
    }

    public function mount($merchandiserId, $merchandiserCustomerId)
    {
        $this->merchandiser = Merchandiser::find($merchandiserId);
        $this->merchandiserCustomer = MerchandiserCustomer::find($merchandiserCustomerId);

        if ($this->merchandiserCustomer->id) {
            $this->last_visit_at = Carbon::parse($this->merchandiserCustomer->last_visit_at)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $this->merchandiserCustomer->last_visit_at = Carbon::parse($this->last_visit_at)->format('Y-m-d');
        $this->merchandiserCustomer->save();
        
        $this->closeModal();
        $this->emitTo('merchandisers.customers.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The merchandiser customer visitation date was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.merchandisers.customers.date-form');
    }
}
