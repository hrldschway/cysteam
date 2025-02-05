<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Traits\Receiptable;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Show extends Component
{
    use LivewireAlert, Receiptable;

    public $bookingId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'generateCartReceipt'
        ];
    }

    public function refresh()
    {
        $this->getBooking();
    }

    protected function getBooking(): Booking
    {
        return Booking::find($this->bookingId);
    }

    protected function getTotalBookingItems(): int
    {
        return BookingItem::selectRaw('COUNT(id) AS total_count')
            ->where('booking_id', $this->bookingId)
            ->pluck('total_count')
            ->first();
    }

    public function checkIfHasCartReceipt()
    {
        $booking = $this->getBooking();
        if ($hasCartReceipt = $booking->cart && $booking->cart->receipts()->exists()) {
            return redirect()->route('reports.receiptDetail', $booking->cart->id);
        }
        $this->alert('warning', 'No Receipt Found', [
            'position' => 'center',
            'timer' => '',
            'toast' => false,
            'text' => 'Generate receipt for the current version of cart?',
            'showConfirmButton' => true,
            'onConfirmed' => 'generateCartReceipt',
            'showCancelButton' => true,
            'onDismissed' => '',
        ]);
    }

    public function generateCartReceipt()
    {
        if ($cart = Cart::where('booking_id', $this->bookingId)->first()) {
            $this->generateReceipt($cart, true);
            return redirect()->route('reports.receiptDetail', $cart->booking_id);
        }
    }

    public function mount(int $bookingId)
    {
        $this->bookingId = $bookingId;
    }

    public function render()
    {
        $booking = $this->getBooking();
        $totalBookingItems = $this->getTotalBookingItems();
        return view('livewire.bookings.show', compact('booking', 'totalBookingItems'));
    }
}
