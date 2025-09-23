<?php

namespace App\Http\Livewire\Bookings;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Cart;
use App\Models\Customer;
use App\Models\Salesperson;
use App\Models\Trucking;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;

class Form extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bookingId;

    public $selectedCustomer;

    public $selectedSalesperson, $selectedSalespersonText;

    public $deliveryDate;

    public $truckingId, $siNumber, $drNumber;

    public $vatType = 'vat_sale';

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
            'selectedSalesperson' => ['bail', 'nullable'],
            'deliveryDate' => ['bail', 'nullable', 'date'],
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
            'bookingModule' => ['required'],
        ];
    }

    protected function messages()
    {
        return [
            'truckingId.exists' => 'Trucking does not exists.',
        ];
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

        $booking->salesperson_id = $this->selectedSalesperson;

        $booking->delivery_date = date('Y-m-d', strtotime($this->deliveryDate));

        $booking->si_number = $this->siNumber;

        $booking->dr_number = $this->drNumber;

        $booking->vat_type = $this->vatType;

        $this->useTrucking && $booking->trucking_id = $this->truckingId ? $this->truckingId : null;

        $booking->booking_module = $this->bookingModule;

        $booking->save();

        if (isset($booking->cart) && $booking->cart) {
            $cart = Cart::find($booking->cart->id);
            $cart->si_number = $this->siNumber;
            $cart->dr_number = $this->drNumber;
            $cart->save();
        }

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

        if (isset($booking->cart) && $booking->cart) {
            $this->siNumber = $booking->si_number;
            $this->drNumber = $booking->dr_number;
        }

        $this->selectedCustomer = object_get($booking, 'customer_id', request()->customerId);

        if ($booking) {
            $this->bookingModule = $booking->booking_module;
            $this->vatType = $booking->vat_type ?? 'vat_sale';
            if ($booking->salesman) {
                $this->selectedSalesperson = $booking->salesperson_id;
                $this->selectedSalespersonText = $booking->salesman->name;
            }
            $this->deliveryDate = $booking->delivery_date ?? null;
        } else {
            $this->bookingModule = request()->bookingModule ? ucwords(request()->bookingModule) : 'Booking';
        }

        $this->truckingId = object_get($booking, 'trucking_id', null);
    }

    public function updatedSelectedCustomer($value)
    {
        $customer = Customer::find($value);

        if (isset($customer->salesperson) && $customer->salesperson) {
            $this->selectedSalesperson = object_get(Customer::select('salesperson_id')->find($value), 'salesperson_id');
            $this->dispatchBrowserEvent('render-salesperson-select', ['salespersonId' => $this->selectedSalesperson]);
            $salesperson = Salesperson::find($this->selectedSalesperson);
            $this->selectedSalespersonText = object_get($salesperson, 'user.name');
        }
    }

    public function render()
    {
        $booking = $this->getBooking();

        $trucking = $this->getTrucking();

        $bookingItemsWithNoTruckingItems = $this->getBookingItemsWithNoTruckingItems();

        return view('livewire.bookings.form', compact('booking', 'trucking', 'bookingItemsWithNoTruckingItems'));
    }
}
