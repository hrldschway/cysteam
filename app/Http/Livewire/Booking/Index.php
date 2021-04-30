<?php

namespace App\Http\Livewire\Booking;

use App\Models\Booking;
use Illuminate\Http\Request;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedStatus' => ['except' => 'all'],
    ];
    
    public $search;

    public $selectedStatus;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render(Request $request)
    {
        $bookings = Booking::searchBookings($this->search)
                    ->when($this->selectedStatus == 'isCompleted', function($query){
                        $query->where('is_done', 1);
                    })
                    ->when($this->selectedStatus == 'isInprogress', function($query) {
                        $query->where('is_done', 0);
                    })
                    ->orderBy('created_at', 'desc')->paginate(15);

        $totalCompleted = Booking::where('is_done', true)->count();

        $totalInprogress = Booking::where('is_done', false)->count();

        return view('livewire.booking.index', compact('bookings', 'totalCompleted', 'totalInprogress'));
    }
}
