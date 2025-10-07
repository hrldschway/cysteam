<?php

namespace App\Http\Livewire\Booking;

use App\Models\Booking;
use Livewire\Component;
use Livewire\WithPagination;

class BookingComparison extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $bookingId;

    public function mount($bookingId)
    {
        $this->bookingId = $bookingId;

        $booking = Booking::find($this->bookingId);
        
        foreach($booking->bookingItems as $bookingItem) {
            $servedQuantity = $bookingItem->item->total_inventory;
            if($bookingItem->cartItem) {
                $bookingItem->served_quantity = $bookingItem->cartItem->quantity;
            } else {
                $bookingItem->served_quantity = $servedQuantity;
                if($servedQuantity >= $bookingItem->quantity) {
                    $bookingItem->served_quantity = $bookingItem->quantity;
                }
            }

            $bookingItem->save();
        }
    }

    public function getToBeServedQuantity($bookingItem) {
        $alreadyServed = $bookingItem->cartItem->quantity ?? 0;
        $needed = max(0, $bookingItem->quantity - $alreadyServed);
        $available = $bookingItem->item->total_inventory ?? 0;
        $toBeServed = min($needed, $available);

        return formattedNumber($toBeServed, 3);
    }

    /**
     * Return HTML for the status badge and progress bar for a booking item.
     * This mirrors the logic used in the Blade but keeps it in the component for testability.
     */
    public function getStatusBadge($bookingItem)
    {
        $requested = $bookingItem->quantity ?? 0;
        $alreadyServed = $bookingItem->cartItem->quantity ?? 0;
        $needed = max(0, $requested - $alreadyServed);
        $available = $bookingItem->item->total_inventory ?? 0;
        $toBeServed = min($needed, $available);
        $percent = $requested > 0 ? round(($bookingItem->cartItem ? $bookingItem->cartItem->quantity : $toBeServed) / $requested * 100) : 0;

        if ($percent == 100) {
            $badgeClass = 'badge badge-success';
            $barClass = 'bg-success';
        } elseif ($percent == 0) {
            $badgeClass = 'badge badge-danger';
            $barClass = 'bg-danger';
        } else {
            $badgeClass = 'badge badge-warning';
            $barClass = 'bg-warning';
        }

        $html = '<span class="' . $badgeClass . '">' . $percent . '%</span>';
        $html .= '<div class="progress mt-2" style="height:6px;">';
        $html .= '<div class="progress-bar ' . $barClass . '" role="progressbar" style="width: ' . $percent . '%" aria-valuenow="' . $percent . '" aria-valuemin="0" aria-valuemax="100"></div>';
        $html .= '</div>';

        return $html;
    }

    public function getTheTotalPrice($bookingItem) {
        $alreadyServed = $bookingItem->cartItem->quantity ?? 0;
        $needed = max(0, $bookingItem->quantity - $alreadyServed);
        $available = $bookingItem->item->total_inventory ?? 0;
        $toBeServed = min($needed, $available);
        $totalPrice = $bookingItem->cartItem ? $bookingItem->cartItem->quantity * ($bookingItem->final_price ?? 0) : ($bookingItem->final_price ?? 0) * $toBeServed;

        return money($totalPrice, 'PHP');
    }

    public function getTheGrandTotal($bookingItems) {
        $grandTotal = 0;
        foreach ($bookingItems as $bookingItem) {
            $alreadyServed = $bookingItem->cartItem->quantity ?? 0;
            $needed = max(0, $bookingItem->quantity - $alreadyServed);
            $available = $bookingItem->item->total_inventory ?? 0;
            $toBeServed = min($needed, $available);
            $grandTotal += $bookingItem->cartItem ? $bookingItem->cartItem->quantity * ($bookingItem->final_price ?? 0) : ($bookingItem->final_price ?? 0) * $toBeServed;
        }

        return money($grandTotal, 'PHP');
    }

    public function render()
    {
        $booking = Booking::find($this->bookingId);

        $bookingItems = $booking->bookingItems()->whereHas('item', function($query) {
                $query->orderBy('name');
            })->get();
        
        return view('livewire.booking.booking-comparison', compact('booking', 'bookingItems'));
    }
}
