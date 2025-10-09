<?php

namespace App\Http\Livewire\Bookings;

use App\Enums\ReceiptType;
use App\Enums\ShippingType;
use App\Models\Booking;
use App\Models\ReceiptNumberLog;
use App\Models\Salesperson;
use Carbon\Carbon;
use Livewire\Component;

class BookingInformation extends Component
{
    public $bookingId;
    public $selectedDueDate = null;
    public $selectedReceiptDate = null;
    public $description = null;
    public $selectedSalesperson, $selectedSalespersonText;
    public $shippingMethod;
    public $receiptNumber;
    public $bookingsCount;
    public $hasReceiptNumber = false;
    public $receiptType = ReceiptType::DELIVERY_RECEIPT;

    protected function getListeners()
    {
        return [
            'refreshTheState' => '$refresh',
        ];
    }

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;
        $booking = Booking::find($bookingId);
        $this->receiptNumber = Carbon::now()->format('y') . '-' . '00001';

        if ($booking->salesperson) {
            $this->selectedSalesperson = $booking->salesperson_id;
            $this->selectedSalespersonText = $booking->salesperson->user->name;
        }

        if ($booking->due_date_at != null) {
            $this->selectedDueDate = Carbon::parse($booking->due_date_at)->format('m/d/Y');
        }

        if ($booking->receipt_date != null) {
            $this->selectedReceiptDate = Carbon::parse($booking->receipt_date)->format('Y-m-d\TH:i');
        }
    }

    public function updatedSelectedDueDate($date)
    {
        $this->selectedDueDate = $date;

        $booking = Booking::find($this->bookingId);
        $booking->due_date_at = Carbon::parse($date)->format('Y-m-d');
        $booking->save();

        $this->emit('setDueDate', 'Due date was set for '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function updatedSelectedSalesperson($value)
    {
        $booking = Booking::find($this->bookingId);

        if(Salesperson::whereId($value)->exists()) {
            $booking->salesperson_id = $value;
            $booking->save();

            $this->emit('attachSalesman', 'Salesperson was attached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
        } else {
            $booking->salesperson_id = null;
            $booking->save();
            
            $this->emit('attachSalesman', 'Salesperson was detached to ' 
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
        }
    }

    public function updatedShippingMethod($value)
    {
        $booking = Booking::find($this->bookingId);
        $booking->shipping_method = $value;
        $booking->save();

        $this->emit('attachShippingMethod', 'Shipping method was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function updatedSelectedReceiptDate($date)
    {
        $formattedDate = Carbon::parse($date)->timezone(auth()->user()->timezone)->format('Y-m-d H:i:s');
        $this->selectedReceiptDate = $formattedDate;

        $booking = Booking::find($this->bookingId);
        $booking->receipt_date = $formattedDate;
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

    public function saveBookingReceiptNumber()
    {
        $booking = Booking::find($this->bookingId);
        $field = $this->receiptType === ReceiptType::SALES_INVOICE ? 'si_number' : 'dr_number';
        $booking->$field = $this->receiptNumber;
        $booking->save();
    }

    public function getLastReceiptNumber()
    {
        $log = ReceiptNumberLog::where('type', $this->receiptType)
            ->orderByDesc('log_at')
            ->first();

        return $log ? $log->receipt_number : null;
    }

    public function getBookingsCountWithSameReceiptNumber()
    {
        $field = $this->receiptType === ReceiptType::SALES_INVOICE ? 'si_number' : 'dr_number';
        return Booking::where($field, $this->receiptNumber)
            ->whereNotNull($field)
            ->where('created_at', '>=', Carbon::now()->subDays(7))
            ->where('is_done', false)
            ->count();
    }

    public function checkIfHasReceiptNumber()
    {
        return ReceiptNumberLog::where('type', $this->receiptType)->exists();
    }

    public function refreshTheState()
    {
        $this->getLastReceiptNumber();
        $this->getBookingsCountWithSameReceiptNumber();
        $this->checkIfHasReceiptNumber();
    }

    public function updateReceiptNumberValue()
    {
        $booking = Booking::find($this->bookingId);
        if ($this->receiptType == ReceiptType::SALES_INVOICE) {
            $booking->si_number = $this->receiptNumber;
            $booking->dr_number = null;
        } else {
            $booking->dr_number = $this->receiptNumber;
            $booking->si_number = null;
        }
        $booking->save();
    }

    public function updatedReceiptNumber($value)
    {
        $booking = Booking::find($this->bookingId);
        $field = $this->receiptType === ReceiptType::SALES_INVOICE ? 'si_number' : 'dr_number';
        $booking->$field = $value;
        $booking->save();

        $this->emit('setDeliveryReceipt', ($this->receiptType === ReceiptType::SALES_INVOICE ? 'Sales invoice' : 'Delivery receipt') . ' was attached to '
                . strtolower(preg_replace('/(?<!\ )[A-Z]/', ' $0', class_basename($booking))) . '.');
    }

    public function updatedReceiptType($value)
    {
        $booking = Booking::find($this->bookingId);
        $lastNumber = $this->getLastReceiptNumber();
        $paddedNumber = $lastNumber ? $this->getTheNextReceiptNumber($lastNumber) : Carbon::now()->format('y') . '-' . '00001';
        $this->receiptNumber = $paddedNumber;
        if ($value === ReceiptType::SALES_INVOICE) {
            $booking->dr_number = null;
            $booking->si_number = $paddedNumber;
        } else {
            $booking->si_number = null;
            $booking->dr_number = $paddedNumber;
        }
        $booking->save();
        $this->hasReceiptNumber = $this->checkIfHasReceiptNumber();
    }

    public function getTheNextReceiptNumber($lastNumber)
    {
        $currentYear = Carbon::now()->format('y');

        // Extract the prefix (year) and the numeric part
        list($year, $numPart) = explode('-', $lastNumber);

        if ($year !== $currentYear) {
            // New year: reset number to 1
            $nextNum = str_pad(1, strlen($numPart), '0', STR_PAD_LEFT);
            $nextFormatted = $currentYear . '-' . $nextNum;
        } else {
            // Same year: increment the number
            $nextNum = str_pad(((int)$numPart + 1), strlen($numPart), '0', STR_PAD_LEFT);
            $nextFormatted = $year . '-' . $nextNum;
        }

        return $nextFormatted; // e.g., "26-00001" if new year, or "25-00003" otherwise
    }


    public function render()
    {
        $year = Carbon::parse(now())->format('y');
        $booking = Booking::find($this->bookingId);
        $shippingTypes = ShippingType::getValues();

        $this->updateReceiptNumberValue();
        $lastNumber = $this->getLastReceiptNumber();
        if ($lastNumber) {
            $nextReceiptNumber = $this->getTheNextReceiptNumber($lastNumber);
            $this->receiptNumber = $nextReceiptNumber;
            $this->saveBookingReceiptNumber();
        }
        $this->bookingsCount = $this->getBookingsCountWithSameReceiptNumber();
        $this->hasReceiptNumber = $this->checkIfHasReceiptNumber();

        return view('livewire.bookings.booking-information', 
            compact('booking', 'shippingTypes'));
    }
}
