<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Trucking;
use Livewire\Component;

class Form extends Component
{
    public $bookingId;

    public $selectedCustomer;

    public $truckingId;

    public $useTrucking = false;

    protected function getBooking()
    {
        $booking = Booking::where('id', $this->bookingId)->first();

        return $booking ? $booking : null; 
    }

    protected function getTrucking()
    {
        $trucking = Trucking::where('id', $this->truckingId)
            ->where('is_closed', 1)->whereHas('truckingItems')->first();

        $isDone = true;
        
        if($trucking) {
            foreach($trucking->truckingItems as $truckingItem) {
                if($truckingItem->quantity > $truckingItem->bookingItems->sum('pivot.quantity')) {
                    $isDone = false;
                }
            }
        }

        return ($isDone === false) ? $trucking : null;
    }

    protected function getCustomers()
    {
        return Customer::orderBy('company')->get();
    }

    protected function rules()
    {
        return [
            'truckingId' => [
                'nullable', 
                'integer', 
                'exists:truckings,id,is_closed,1',
                function ($attribute, $value, $fail) {
                    $trucking = Trucking::find($value);
                    $isDone = true;
                    if($trucking) {
                        foreach($trucking->truckingItems as $truckingItem) {
                            if($truckingItem->quantity > $truckingItem->bookingItems->sum('pivot.quantity')) {
                                $isDone = false;
                            }
                        }
                    }
                    if($isDone) {
                        $fail('The trucking items of this trucking has been used up. Select another.');
                    }
                },  
            ],
        ];
    }

    protected function messages()
    {
        return [ 
            'truckingId.exists' => 'Trucking does not exists.',  
        ];
    }

    public function updated($propertyName)
    {
        return $this->validateOnly($propertyName);
    }

    public function updatedTruckingId($value)
    {
        $this->validate();

        $this->getTrucking();
    }

    public function save()
    {
        $this->validate();

        $booking = $this->getBooking();

        if(!$booking) {
            $booking = new Booking();
        }

        $booking->customer_id = $this->selectedCustomer;
        if($this->useTrucking) {
            $booking->trucking_id = $this->truckingId ? $this->truckingId : null;
        }

        $booking->save();

        if($this->bookingId) {
            session()->flash('status', 'The booking was updated.');
        } else {
            session()->flash('status', 'The booking was created.');
        }

        return redirect()->route('bookings.show', $booking->id);
    }

    public function mount($booking = null)
    {
        $this->bookingId = $booking;

        $booking = $this->getBooking();

        $this->selectedCustomer = object_get($booking, 'customer_id', null);

        $this->truckingId = object_get($booking, 'trucking_id', null);
    }

    public function render()
    {
        $booking = $this->getBooking();

        $customers = $this->getCustomers();
        
        $trucking = $this->getTrucking();

        return view('livewire.bookings.form', compact('booking', 'customers', 'trucking'));
    }
}
