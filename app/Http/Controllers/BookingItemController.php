<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingItemRequest;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Item;
use Illuminate\Http\Request;

class BookingItemController extends Controller
{
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Booking $booking)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        return view('booking_item.create', compact('booking'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking, BookingItem $bookingItem)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        return view('booking_item.edit', compact('booking', 'bookingItem'));
    }

    public function destroy(Booking $booking, BookingItem $bookingItem)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        $bookingItem->truckingItems()->detach();
        
        $bookingItem->sizes()->detach();
        
        $bookingItem->delete();

        return redirect()->route('bookings.show', $booking->id)->withStatus('The booking item was deleted.');
    }
}
