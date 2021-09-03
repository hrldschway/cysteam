<?php

namespace App\Http\Livewire\Booking;

use App\Enums\ReceiptType;
use App\Models\Booking;
use Illuminate\Support\Carbon;
use Livewire\Component;

class BookingCart extends Component
{
    public $bookingId;
    public $selectedReceiptType = null;
    public $receipt;
    public $drNumber = null;
    public $siNumber = null;
    public $selectedDueDate = null;
    public $selectedReceiptDate = null;
    public $description = null;

    protected $listeners = [
        "selectedDueDate" => 'getSelectedDueDate',
        "selectedReceiptDate" => 'getSelectedReceiptDate'
    ];

    public function updatedSelectedReceiptType($receipt)
    {
        $this->receipt = $receipt;
    }

    public function updatedDrNumber($value)
    {
        $booking = Booking::find($this->bookingId);
        $booking->dr_number = $value;
        $booking->save();

        $this->emit('attachDrNumber', 'Delivery number was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function updatedSiNumber($value)
    {
        $booking = Booking::find($this->bookingId);
        $booking->si_number = $value;
        $booking->save();

        $this->emit('attachSiNumber', 'Sales Invoice number was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function getSelectedDueDate($date)
    {
        dd($date);
        $this->selectedDueDate = $date;

        $booking = Booking::find($this->bookingId);
        $booking->due_date_at = Carbon::createFromFormat('m/d/Y', $date);
        $booking->save();

        $this->emit('setDueDate', 'Due date was set for '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function getSelectedReceiptDate($date)
    {
        // dump($date);
        // dump(Carbon::createFromFormat('Y-m-d H:i:s', Carbon::parse($date))->timezone(auth()->user()->timezone));
        // dd(Carbon::parse($date)->timezone(auth()->user()->timezone)->format('Y-m-d H:i:s'));

        $date = Carbon::parse($date)->timezone(auth()->user()->timezone)->format('Y-m-d H:i:s');
        // dd($date);
        $this->selectedReceiptDate = $date;

        $booking = Booking::find($this->bookingId);
        // $booking->receipt_date = Carbon::createFromFormat('m/d/Y', $date);
        $booking->receipt_date = $date;
        $booking->save();

        $this->emit('setReceiptDate', 'Receipt date was set for '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function updatedDescription($value)
    {
        $booking = Booking::find($this->bookingId);
        $booking->description = $value;
        $booking->save();

        $this->emit('attachDescription', 'Description was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function saveBookingCart()
    {
        dump($this->selectedDueDate);
    }

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
        $booking = Booking::find($this->bookingId);

        if ($booking->dr_number) {
            $this->selectedReceiptType = ReceiptType::DELIVERY_RECEIPT;
            $this->receipt = ReceiptType::DELIVERY_RECEIPT;
            $this->drNumber = $booking->dr_number;

            if ($booking->due_date_at) {
                $this->selectedDueDate = Carbon::parse($booking->due_date_at)->format('m/d/Y');
            }

            if ($booking->receipt_date) {
                // $this->selectedReceiptDate = Carbon::parse($booking->receipt_date)->format('m/d/Y');
                $this->selectedReceiptDate = $booking->receipt_date;
            }

            $this->description = $booking->description;

        } elseif ($booking->si_number) {
            $this->selectedReceiptType = ReceiptType::SALES_INVOICE;
            $this->receipt = ReceiptType::SALES_INVOICE;
            $this->siNumber = $booking->si_number;

            if ($booking->due_date_at) {
                $this->selectedDueDate = Carbon::parse($booking->due_date_at)->format('m/d/Y');
            }

            if ($booking->receipt_date) {
                // $this->selectedReceiptDate = Carbon::parse($booking->receipt_date)->format('m/d/Y');
                $this->selectedReceiptDate = $booking->receipt_date;
            }

            $this->description = $booking->description;
        }

        request()->drNumber && $this->drNumber = request()->drNumber;
        request()->siNumber && $this->siNumber = request()->siNumber;
        request()->selectedDueDate && $this->selectedDueDate = request()->selectedDueDate;
        request()->selectedReceiptDate && $this->selectedReceiptDate = request()->selectedReceiptDate;
        request()->description && $this->description = request()->description;
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        if ($this->drNumber || $this->siNumber || $this->selectedDueDate || $this->selectedReceiptDate || $this->description) {
            if ($this->receipt == ReceiptType::DELIVERY_RECEIPT) {
                $booking->dr_number = $this->drNumber;
            } elseif ($this->receipt == ReceiptType::SALES_INVOICE) {
                $booking->si_number = $this->siNumber;
            }

            if (!is_null($this->selectedDueDate)) {
                $booking->due_date_at = Carbon::createFromFormat('m/d/Y', $this->selectedDueDate);
            } else {
                $booking->due_date_at = null;
            }

            if (!is_null($this->selectedReceiptDate)) {
                // $booking->receipt_date = Carbon::createFromFormat('m/d/Y', $this->selectedReceiptDate);
                $booking->receipt_date = $this->selectedReceiptDate;
            } else {
                $booking->receipt_date = null;
            }

            $booking->description = $this->description;

            $booking->save();
        }

        $receiptTypes = ReceiptType::getValues();

        return view('livewire.booking.booking-cart', compact('receiptTypes', 'booking'));
    }
}
