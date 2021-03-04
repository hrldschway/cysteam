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
        $items = Item::all('id', 'name', 'price');

        return view('booking_item.create', compact('booking', 'items'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\BookingItem  $bookingItem
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking, BookingItem $bookingItem)
    {
        return view('booking_item.edit', compact('booking', 'bookingItem'));
    }
}
