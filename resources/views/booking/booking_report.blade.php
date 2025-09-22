@extends('layouts.admin')

@section('title', 'Booking Report')

@section('head')
<style>
@media print {
    .no-printme, .DefaultClass .no-printme {
        display: none !important;
    }
    
    .printme {
        display: block !important;
    }
    
    body {
        background: white;
    }
    
    .card {
        box-shadow: none !important;
        border: none !important;
    }
    
    .table td, .table th {
        padding: 0.5rem !important;
        font-size: 12px !important;
    }
    
    h1 {
        font-size: 24px !important;
        margin-bottom: 20px !important;
    }
    
    .border {
        border: 1px solid #000 !important;
    }
    
    .rounded, .rounded-md {
        border-radius: 0 !important;
    }
}
</style>
@endsection

@section('breadcrumb-items')
<div class="flex no-printme DefaultClass">
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Booking Report</a>
    </li>
</div>
@endsection

@section('content')
    <div class="w-100 d-flex justify-content-end">
        <x-font-family/>
    </div>
    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <!-- begin: Invoice-->
                <div class="printme">
                    @if ($booking->booking_module == 'Quotation')
                        <h1 class="text-center mb-10" style="font-weight: 600; letter-spacing: 2px">QUOTATION OVERVIEW</h1>
                    @else
                        <h1 class="text-center mb-10" style="font-weight: 600; letter-spacing: 2px"> BOOKING OVERVIEW</h1>
                    @endif
                </div>
                <div class="d-flex justify-content-between mt-2" style="height: 4rem; width: 100%">
                    <div class=" d-flex justify-content-between border border-dark rounded-md p-3 mr-2" style="width: 50% !important">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Customer:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-right text-xl">    
                                {{ $booking->customer->name }}
                            </span>
                        </div>
                    </div>
                
                    <div class=" d-flex justify-content-between border border-dark rounded-md p-3 ml-2"
                        style="width: 50% !important">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Estimate Total Payment:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-right text-xl">@money($booking->total_payment ?? 0, 'PHP')</span>
                        </div>
                    </div>
                </div>    
    
                <div class="d-flex justify-content-between mt-4">
                    <span class="text-xl font-medium mx-2">Items</span>
                    <div>
                        <span class="text-xl font-medium text-muted ">No. of Items: </span>
                        <span class="font-bold text-xl mx-2">{{ $totalBookingItems }}</span>
                    </div>
                </div>
                <div class="col-12 border border-dark mt-2 rounded">
                    <table class="table">
                        <thead>
                        <tr>
                            <th class="text-left">Item </th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">UOM</th>
                            <th class="text-center">Price</th>
                            <th class="text-center">Discount</th>
                            <th class="text-right">Total Price</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->bookingItems as $bookingItem)
                                @foreach ($bookingItem->sizes as $size)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $bookingItem->item->name }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ round($size->pivot->total, 3) }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $size->unit_of_measurement }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @money($bookingItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @if($bookingItem->is_discount_percentage)
                                                {{ $bookingItem->discount }}
                                            @else
                                                @money($bookingItem->discount 
                                                    * $size->total_quantity 
                                                    ?? 0, 'PHP')
                                            @endif
                                        </td>
                                        <td class="text-right text-xl p-0">
                                            @money(($bookingItem->price_with_tax
                                            * (100 - $bookingItem->discount_rate) / 100)
                                            * $size->total_quantity ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endforeach
    
                                @if($bookingItem->quantity_by_piece)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $bookingItem->item->name }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $bookingItem->quantity_by_piece }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @money($bookingItem->price_with_tax ?? 0, 'PHP')
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @if($bookingItem->is_discount_percentage)
                                                {{ $bookingItem->discount }}
                                            @else
                                                @money($bookingItem->discount 
                                                    * $bookingItem->quantity_by_piece 
                                                    ?? 0, 'PHP')
                                            @endif
                                        </td>
                                        <td class="text-right text-xl p-0">
                                            @money(($bookingItem->price_with_tax
                                            * (100 - $bookingItem->discount_rate) / 100)
                                            * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <!-- end: Invoice-->
                <div class="text-center mt-4 text-muted">
                    Note: Discount is applied
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center py-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" 
               class="btn btn-primary font-weight-bold float-right mr-2">
                <i class="icon-xl la la-receipt"></i> 
                @if ($booking->booking_module == 'Quotation')
                    Print Quotation
                @else
                    Print Booking
                @endif
            </a>
            <button type="button" class="btn btn-secondary font-weight-bold float-right mr-2" 
                onclick="window.print();">
                <i class="icon-xl la la-print"></i> Print Preview
            </button>
        </div>
    </div>
@endsection