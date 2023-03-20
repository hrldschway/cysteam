<?php

namespace App\Http\Livewire\Booking;

use App\Enums\ShippingType;
use App\Models\Booking;
use Livewire\Component;

class BookingShippingMethod extends Component
{
    public $bookingId;
    public $shipping_method;

    protected function rules()
    {
        return [
            'shipping_method' => ['bail', 'required']
        ];
    }

    public function updatedShippingMethod($value)
    {
        $booking = $this->getBooking();
        $booking->shipping_method = $value;
        $booking->save();

        $this->emit('attachShippingMethod', 'Shipping method was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
        $booking = $this->getBooking();
        $this->shipping_method = $booking->shipping_method;
    }

    public function getBooking()
    {
        return Booking::find($this->bookingId);
    }

    public function render()
    {
        $shippingTypes = ShippingType::getValues();

        $booking = $this->getBooking();

        return view('livewire.booking.booking-shipping-method', compact('shippingTypes', 'booking'));
    }
}
