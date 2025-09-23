<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\BookingModule;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Traits\Receiptable;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Throwable;

class Show extends Component
{
    use LivewireAlert, Receiptable;

    public $bookingId;

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'generateCartReceipt',
            'deleteBooking'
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

    public function delete(Booking $booking)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Booking?',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deleteBooking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['booking' => $booking->id]
        ]);
    }

    public function deleteBooking($data)
    {
        if ($booking = Booking::find(Arr::get($data, 'data.booking'))) {
            if ($booking->cart && $booking->booking_module == BookingModule::BOOKING) {
                return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
            }
            try {
                foreach ($booking->bookingItems as $bookingItem) {
                    $bookingItem->sizes()->detach();
                    $bookingItem->delete();
                }
                $booking->delete();
            } catch (Throwable $th) {
                info($th);
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'Booking was successfully deleted.',
            ]);

            return redirect()->route('bookings.index');
        }
    }

    public function render()
    {
        $booking = $this->getBooking();
        $totalBookingItems = $this->getTotalBookingItems();
        return view('livewire.bookings.show', compact('booking', 'totalBookingItems'));
    }
}
