<?php

namespace App\Http\Livewire\Bookings\Forms;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use App\Models\Salesperson;
use App\Models\Trucking;
use App\Services\Cookie\BookingCookieService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent
{
    use LivewireAlert;

    public $bookingId;
    public $bookingModule;
    public $useTrucking;
    public $customerName;
    public $salespersonName;
    public $customerId, $salespersonId, $isCustomPrice = 0,
        $deliveryDate, $truckingId, $siNumber, $drNumber, $vatType = 'vat_sale';

    protected function rules()
    {
        return [
            'customerId' => ['bail', 'required', 'exists:customers,id'],
            'salespersonId' => ['bail', 'nullable', 'exists:salespersons,id'],
            'deliveryDate' => ['bail', 'nullable', 'date'],
            'isCustomPrice' => ['bail', 'boolean'],
            'vatType' => ['required', 'in:vat_sale,zero_rated,vat_exempt'],
            'truckingId' => [
                'bail',
                'nullable',
                'integer',
                'exists:truckings,id',
                function ($attribute, $value, $fail) {
                    if ($trucking = Trucking::find($value)) {
                        $truckingItemIds = DB::table('trucking_items')->select('item_id')
                            ->where('trucking_id', $this->truckingId)->pluck('item_id');
                        $bookingItemIds = DB::table('booking_items')->select('item_id')
                            ->where('booking_id', $this->bookingId)->pluck('item_id');
                        $diffItemIds = $bookingItemIds->diff($truckingItemIds);
                        if ($diffItemIds->isNotEmpty()) {
                            $fail('Unable to attach the trucking because it there are booking items that are not included in trucking. Please choose other trucking.');
                        }
                        if ($trucking->is_locked) {
                            $fail('The trucking is currently locked. Select another trucking.');
                        }
                    }
                    $trucking = Trucking::find($value);
                    if ($trucking && $trucking->is_locked) {
                        $fail('The trucking is currently locked. Select another trucking.');
                    }
                }
            ],
        ];
    }

    public function getBooking()
    {
        return Booking::find($this->bookingId);
    }

    public function getTrucking()
    {
        return Trucking::find($this->truckingId);
    }

    public static function modalMaxWidth(): string
    {
        return '3xl';
    }

    protected function getBookingItemsWithNoTruckingItems()
    {
        if ($this->truckingId) {
            $truckingItemIds = DB::table('trucking_items')->select('item_id')
                ->where('trucking_id', $this->truckingId)->pluck('item_id');
            $bookingItemIds = DB::table('booking_items')->select('item_id')
                ->where('booking_id', $this->bookingId)->pluck('item_id');
            $diffItemIds = $bookingItemIds->diff($truckingItemIds);
            return BookingItem::with('item:id,name')
                ->where('booking_id', $this->bookingId)
                ->whereIn('item_id', $diffItemIds)->paginate();
        }
        return collect();
    }

    public function updatedCustomerId($value)
    {
        $customer = Customer::find($value);
        $firstSalesperson = $customer->salespersons->first();

        if ($firstSalesperson) {
            $this->salespersonId = $customer->salespersons->first()->pivot->salesperson_id;
            $this->dispatchBrowserEvent('render-salesperson-select', ['salespersonId' => $this->salespersonId]);
            $salesperson = Salesperson::find($this->salespersonId);
            $this->salespersonName = object_get($salesperson, 'user.name');
        } else {
            $this->salespersonId = null;
        }
    }

    public function save(BookingCookieService $bookingCookieService)
    {
        $this->validate();

        $statusMessage = $this->bookingId ?
            'The ' . $this->bookingModule . ' was successfully updated.' :
            'The ' . $this->bookingModule . ' was successfully created.';

        try {
            DB::beginTransaction();
            $booking = Booking::updateOrCreate(['id' => $this->bookingId], [
                'customer_id' => $this->customerId,
                'salesperson_id' => $this->salespersonId,
                'is_custom_price' => $this->isCustomPrice,
                'vat_type' => $this->vatType,
                'delivery_date' => isset($this->deliveryDate) ?
                    Carbon::parse($this->deliveryDate)->format('Y-m-d') : null,
                'trucking_id' => $this->truckingId,
                'si_number' => $this->siNumber,
                'dr_number' => $this->drNumber,
                'booking_module' => $this->bookingModule,
                'salesman_id' => auth()->user()->id
            ]);

            $bookingCookieService->disableUsingCustomPrice();
            if ($this->isCustomPrice) {
                $bookingCookieService->enableUsingCustomPrice();
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw ($th);
        }

        $this->closeModal();
        $this->emitTo('booking.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

        if (!$this->bookingId) {
            return redirect()->route('bookings.show', $booking->id);
        }
    }

    public function mount(BookingCookieService $bookingCookieService, $bookingModule, $bookingId = null)
    {
        $this->bookingModule = $bookingModule;
        $this->bookingId = $bookingId;
        $booking = $this->getBooking();

        if ($booking) {
            $this->customerId = object_get($booking, 'customer_id', $this->customerId);
            $this->salespersonId = object_get($booking, 'salesperson_id', $this->salespersonId);
            $this->isCustomPrice = object_get($booking, 'is_custom_price', $this->isCustomPrice);
            $this->vatType = object_get($booking, 'vat_type', $this->vatType);
            $this->deliveryDate = isset($booking->delivery_date) ? Carbon::parse($booking->delivery_date)->format('Y-m-d') : null;
            $this->customerName = object_get($booking->customer, 'name', null);
            $this->salespersonName = object_get($booking->salesperson && $booking->salesperson->user, 'name', null);
        }

        if (isset($booking->cart) && $booking->cart) {
            $this->siNumber = $booking->si_number;
            $this->drNumber = $booking->dr_number;
        }

        $this->truckingId = object_get($booking, 'trucking_id', null);
        if ($this->truckingId) {
            $this->useTrucking = true;
        }

        $this->isCustomPrice = $bookingCookieService->useCustomPrice();
    }

    public function updateVatType($vatType)
    {
        $this->vatType = $vatType;
    }

    public function render()
    {
        $trucking = $this->getTrucking();
        $bookingItemsWithNoTruckingItems = $this->getBookingItemsWithNoTruckingItems();

        return view('livewire.bookings.forms.create', compact('trucking', 'bookingItemsWithNoTruckingItems'));
    }
}
