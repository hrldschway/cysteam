<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Customer;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $bookings = Booking::orderBy('created_at', 'desc')->paginate(15);

        $totalCompleted = Booking::where('is_done', true)->count();

        $totalInprogress = Booking::where('is_done', false)->count();

        return view('booking.index', compact('bookings', 'totalCompleted', 'totalInprogress'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $customers = Customer::all('id', 'personnel_name', 'extension_name', 'company');

        return view('booking.create', compact('customers'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(BookingRequest $request)
    {
        $booking = new Booking($request->validated());

        $booking->save();

        return redirect()->route('bookings.show', $booking->id)->withStatus('Booking was added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function show(Booking $booking)
    {
        $bookingItems = $booking->bookingItems()->paginate(15);
        
        return view('booking.show', compact('booking', 'bookingItems'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function edit(Booking $booking)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        $customers = Customer::all('id', 'personnel_name', 'extension_name', 'company');

        return view('booking.edit', compact('booking', 'customers'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Booking  $booking
     * @return \Illuminate\Http\Response
     */
    public function update(BookingRequest $request, Booking $booking)
    {
        $booking->fill($request->validated())->save();

        return redirect()->route('bookings.show', $booking->id)->withStatus('Booking was updated!');
    }

    public function destroy(Booking $booking)
    {
        if($booking->cart) {
            return redirect()->back()->withStatus('The booking has been finished. You can view the receipt instead.');
        }

        $booking->delete();

        return redirect()->route('bookings.index')->withStatus('The booking was deleted.');
    }

    public function booking(Booking $booking) 
    {
        return view('booking.booking_comparison', compact('booking'));
    }

    public function bookingReport(Booking $booking, BookingItem $bookingItem)
    {
        return view('booking.booking_report', compact('booking', 'bookingItem'));
    }

    public function checkout(Booking $booking)
    {
        return view('booking.checkout', compact('booking'));
    }
}
