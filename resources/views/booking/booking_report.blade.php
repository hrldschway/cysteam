@extends('layouts.admin')

@section('title', 'Booking Report')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Booking Report</a>
    </li>
</div>
@endsection

@section('content')
<div class="card card-custom">
    <div class="card-body">
        <!-- begin: Invoice-->
        <div class="printme">
            <h1 class="text-center mb-10" style="font-weight: 600; letter-spacing: 2px">BOOKING OVERVIEW</h1>
        </div>
        <div class="d-flex justify-content-between mt-2" style="height: 4rem; width: 100%">
            <div class=" d-flex justify-content-between border border-dark rounded-md p-3 mr-2" style="width: 50% !important">
                <div class="d-flex flex-col justify-content-center">
                    <span class="text-left font-weight-bold text-xl">Customer:</span>
                </div>
    
                <div class="d-flex flex-col justify-content-center">
                    <span class="text-right text-xl text-center">    
                    @if (!$booking->customer->company)
                        {{ $booking->customer->personnel_name }}
                    @else
                        ({{ $booking->customer->company }}) - {{ $booking->customer->personnel_name }}
                    @endif</span>
                </div>
            </div>
         
            <div class=" d-flex justify-content-between border border-dark rounded-md p-3 ml-2" style="width: 50% !important">
                <div class="d-flex flex-col justify-content-center">
                    <span class="text-left font-weight-bold text-xl">Estimate Total Payment:</span>
                </div>
    
                <div class="d-flex flex-col justify-content-center">
                    <span class="text-right text-xl text-center">@money($booking->total_payment ?? 0, 'PHP')</span>
                </div>
            </div>
        </div>    

        <div class="d-flex justify-content-between mt-4">
            <span class="text-xl font-medium mx-2">Booking Items</span>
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
                    <th class="text-right">Total Price</th>
                  </tr>
                </thead>
                <tbody>
                    @foreach ($booking->bookingItems as $bookingItem)
                         @foreach ($bookingItem->sizes as $size )
                            <tr>
                                <td class="text-left text-xl p-0">
                                    {{ $bookingItem->item->name }}
                                </td>
                                <td class="text-center text-xl p-0">
                                    @foreach($bookingItem->sizes as $size)
                                        {{ $size->pivot->total }}
                                    @endforeach
                                </td>
                                <td class="text-center text-xl p-0">
                                    @foreach($bookingItem->sizes as $size)
                                        {{ $size->unit_of_measurement }}
                                    @endforeach
                                </td>
                                <td class="text-center text-xl p-0">
                                    @foreach($bookingItem->sizes as $size)
                                        @money(round($bookingItem->price * 1.12, 2) * $size->quantity ?? 0, 'PHP')
                                    @endforeach
                                </td>
                                <td class="text-right text-xl p-0">
                                    @foreach($bookingItem->sizes as $size)
                                        @money(round($bookingItem->price * 1.12, 2) * $size->quantity * $size->pivot->total ?? 0, 'PHP')
                                    @endforeach
                                </td>
                            </tr>
                    @endforeach
                    @if($bookingItem->quantity_by_piece)
                        <tr>
                            <td class="text-left text-xl p-0">
                                {{ $bookingItem->item->name }}
                            </td>
                            <td class="text-center text-xl p-0">
                                @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                    {{ $bookingItem->quantity_by_piece }}
                                @endif
                            </td>
                            <td class="text-center text-xl p-0">
                                @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                    {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                @endif  
                            </td>
                            <td class="text-center text-xl p-0">
                                @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                    @money(round($bookingItem->price * 1.12, 2) ?? 0, 'PHP')
                                @endif
                            </td>
                            <td class="text-right text-xl p-0">
                                @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                       @money(round($bookingItem->price * 1.12, 2) * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                @endif
                            </td>
                        </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
        <!-- end: Invoice-->
        <div class="text-center mt-4 text-muted">
            Note: Discount is not applied
        </div>
    </div>
</div>
<!--end::Card-->
<!-- begin: Invoice action-->
    <div class="row justify-content-center py-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
                <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();">
                    <i class="icon-xl la la-receipt"></i> Print</button>
            {{-- </div> --}}
        </div>
    </div>
<!-- end: Invoice action-->
@endsection