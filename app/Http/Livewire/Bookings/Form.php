<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\BookingModule;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Trucking;
use Livewire\Component;

class Form extends Component
{
    public $bookingId;

    public $selectedCustomer;

    public $truckingId;

    public $bookingModule;

    public $useTrucking = false;

    protected function getBooking()
    {
        return Booking::find($this->bookingId);
    }

    protected function getTrucking()
    {
        return Trucking::where('id', $this->truckingId)
            ->whereHas('truckingItems')->first();
    }

    protected function rules()
    {
        return [
            'selectedCustomer' => ['required', 'exists:customers,id'],
            'truckingId' => [
                'bail',
                'nullable',
                'integer',
                'exists:truckings,id',
                function ($attribute, $value, $fail) {
                    $trucking = Trucking::find($value);
                    if ($trucking && $trucking->is_locked) {
                        $fail('The trucking is currently locked. Select another trucking.');
                    }
                }
            ],
            'bookingModule' => ['required'],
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

        !$booking && $booking = new Booking();

        $booking->customer_id = $this->selectedCustomer;

        $this->useTrucking && $booking->trucking_id = $this->truckingId ? $this->truckingId : null;

        $booking->booking_module = $this->bookingModule;

        $booking->save();

        if ($this->bookingId) {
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

        $this->selectedCustomer = object_get($booking, 'customer_id', request()->customerId);

        if ($booking) {
            $this->bookingModule = $booking->booking_module;
        } else {
            $this->bookingModule = request()->bookingModule ? ucwords(request()->bookingModule) : 'Booking';
        }

        $this->truckingId = object_get($booking, 'trucking_id', null);
    }

    public function render()
    {
        $booking = $this->getBooking();

        $trucking = $this->getTrucking();

        return view('livewire.bookings.form', compact('booking', 'trucking'));
    }
}
