<?php

declare(strict_types = 1);

namespace App\Charts;

use App\Models\Booking;
use Chartisan\PHP\Chartisan;
use ConsoleTVs\Charts\BaseChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingComparisonChart extends BaseChart
{
    public ?string $name = 'booking_comparison_chart';
    /**
     * Handles the HTTP request for the given chart.
     * It must always return an instance of Chartisan
     * and never a string or an array.
     */
    public function handler(Request $request): Chartisan
    {
        $booking = Booking::find($request->bookingId);

        $bookingQuantity = $booking->bookingItems->sum('quantity');

        $cartQuantity = $booking->cart->cartItems->sum('quantity');

        $servedPercentage = (($cartQuantity / $bookingQuantity) * 100);

        $orderedPercentage = 100 - $servedPercentage;

        return Chartisan::build()
            ->labels(['Ordered', 'Served'])
            ->dataset('Percentage', [$orderedPercentage, $servedPercentage]);
    }
}