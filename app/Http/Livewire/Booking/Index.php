<?php

namespace App\Http\Livewire\Booking;

use App\Models\Booking;
use App\Models\Salesperson;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'All'],
        'selectedSalesperson' => ['except' => 'All']
    ];
    
    public $search;

    public $selectedStatus = 'All';

    public $selectedSalesperson = 'All';

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function filteredBookings()
    {
        $bookings = Booking::searchBookings($this->search)
        ->when($this->selectedSalesperson != 'All', function ($query) {
            $query->where('salesperson_id', $this->selectedSalesperson);
        })->when($this->selectedStatus == 'isCompleted', function($query){
            $query->where('is_done', 1);
        })->when($this->selectedStatus == 'isInprogress', function($query) {
            $query->where('is_done', 0);
        });

        return $bookings;
    }

    public function render(Request $request)
    {
        $salespersons = Salesperson::all();

        $bookings = $this->filteredBookings()->orderBy('created_at', 'desc')->paginate(15);

        $totalCompleted = Booking::where('is_done', true)->count();

        $totalInprogress = Booking::where('is_done', false)->count();

        return view('livewire.booking.index', compact('bookings', 'totalCompleted', 'totalInprogress', 'salespersons'));
    }
}
