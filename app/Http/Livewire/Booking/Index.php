<?php

namespace App\Http\Livewire\Booking;

use App\Enums\BookingModule;
use App\Enums\CartState;
use App\Enums\CheckoutStateType;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Salesperson;
use App\Models\Size;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;
use Throwable;

class Index extends Component
{
    use WithPagination, LivewireAlert;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'All'],
        'selectedSalesperson' => ['except' => 'All'],
        'selectedCheckoutStatus' => ['except' => 'All']
    ];

    protected function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'duplicateBooking',
            'deleteBooking'
        ];
    }

    public $search;
    public $selectedStatus = 'All';
    public $selectedSalesperson = 'All';
    public $selectedCheckoutStatus = 'All';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedSelectedStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedCheckoutStatus()
    {
        $this->resetPage();
    }

    public function updatedSelectedSalesperson()
    {
        $this->resetPage();
    }

    public function filteredBookings()
    {
        $bookings = Booking::select('bookings.*')
            ->selectRaw('COALESCE(customers.credit_limit, 0) AS credit_limit')
            ->join('customers', 'customers.id', 'bookings.customer_id')
            ->where(function ($query) {
                $query->where('bookings.id', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('customers.name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('customers.company', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('customers.personnel_name', 'LIKE', '%' . $this->search . '%')
                    ->orWhere('customers.extension_name', 'LIKE', '%' . $this->search . '%');
            })->where(function ($query) {
                $query->whereHas('cart', function ($query) {
                    $query->where('state', CartState::COMPLETED);
                })->orWhereDoesntHave('cart');
            })
            ->when($this->selectedSalesperson != 'All', function ($query) {
                $query->where('bookings.salesperson_id', $this->selectedSalesperson);
            })->when($this->selectedStatus == 'isCompleted', function ($query) {
                $query->where('bookings.is_done', 1);
            })->when($this->selectedCheckoutStatus != 'All', function ($query) {
                $query->where('bookings.checkout_status', $this->selectedCheckoutStatus);
            })->when($this->selectedStatus == 'isInprogress', function ($query) {
                $query->where('bookings.is_done', 0);
            })->when($this->selectedStatus == BookingModule::QUOTATION, function ($query) {
                $query->where('booking_module', $this->selectedStatus);
            });
            
        return $bookings;
    }

    public function confirmDuplicateBooking(Booking $booking)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => 3000,
            'timer' => null,
            'toast' => false,
            'title' => 'Duplicate ' . $booking->booking_module,
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'duplicateBooking',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Duplicate',
            'reverseButtons' => true,
            'data' => ['booking' => $booking->id]
        ]);
    }

    public function duplicateBooking($data)
    {
        try {
            DB::beginTransaction();
            if ($booking = Booking::find(Arr::get($data, 'data.booking'))) {
                $duplicateBooking = new Booking();
                $duplicateBooking->customer_id = $booking->customer_id;
                $duplicateBooking->trucking_id = $booking->trucking_id;
                $duplicateBooking->salesperson_id = $booking->salesperson_id;
                $duplicateBooking->salesman_id = auth()->user()->id;
                $duplicateBooking->dr_number = $booking->dr_number;
                $duplicateBooking->document_id = $booking->document_id;
                $duplicateBooking->si_number = $booking->si_number;
                $duplicateBooking->due_date_at = $booking->due_date_at;
                $duplicateBooking->receipt_date = $booking->receipt_date;
                $duplicateBooking->description = $booking->description;
                $duplicateBooking->booking_module = $booking->booking_module;
                $duplicateBooking->delivery_date = $booking->delivery_date;
                $duplicateBooking->shipping_method = $booking->shipping_method;
                $duplicateBooking->is_custom_price = $booking->is_custom_price;
                $duplicateBooking->vat_type = $booking->vat_type;
                $duplicateBooking->is_done = 0;
                $duplicateBooking->save();

                foreach ($booking->bookingItems as $bookingItem) {
                    $newBookingItem = new BookingItem();
                    $newBookingItem->booking_id = $duplicateBooking->id;
                    $newBookingItem->item_id = $bookingItem->item_id;
                    $newBookingItem->price = $bookingItem->price;
                    $newBookingItem->custom_price = $bookingItem->custom_price;
                    $newBookingItem->final_price = $bookingItem->final_price;
                    $newBookingItem->price_markup_percentage = $bookingItem->price_markup_percentage;
                    $newBookingItem->price_markup_amount = $bookingItem->price_markup_amount;
                    $newBookingItem->quantity = $bookingItem->quantity;
                    $newBookingItem->served_quantity = $bookingItem->served_quantity;
                    $newBookingItem->discount = $bookingItem->discount;
                    $newBookingItem->is_discount_percentage = $bookingItem->is_discount_percentage;
                    $newBookingItem->discount_rate = $bookingItem->discount_rate;
                    $newBookingItem->save();

                    foreach ($bookingItem->sizes as $size) {
                        $newBookingItem->sizes()->attach($size->id, [
                            'total' => $size->pivot->total,
                        ]);
                    }
                }

                $this->emitTo('booking.index', 'refresh');
                $this->alert('success', '', [
                    'position' => 'center',
                    'timer' => 3000,
                    'toast' => false,
                    'text' => $booking->booking_module . ' was successfully duplicated.',
                ]);
            }
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            $this->alert('warning', '', [
                'position' => 'center',
                'timer' => null,
                'toast' => false,
                'text' => $th->getMessage(),
                'cancelButtonText' => 'Close',
                'showCancelButton' => true,
            ]);
        }
    }

    public function openBookingModal()
    {
        return;
    }

    public function openQuotationModal()
    {
        return;
    }

    public function confirmDeleteBooking(Booking $booking)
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
        }
    }

    public function render(Request $request)
    {
        $salespersons = Salesperson::all();
        $bookings = $this->filteredBookings()
            ->orderBy('created_at', 'desc')->paginate(15);
        $totalCompleted = Booking::where('is_done', true)->count();
        $totalInprogress = Booking::where('is_done', false)->count();
        $totalQuotation = Booking::where('booking_module', BookingModule::QUOTATION)->count();
        $checkoutStateTypes = CheckoutStateType::getValues();

        return view('livewire.booking.index', 
            compact(
                'bookings', 
                'totalCompleted', 
                'totalInprogress', 
                'salespersons',
                'totalQuotation',
                'checkoutStateTypes'
            )
        );
    }
}
