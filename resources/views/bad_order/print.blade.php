@extends('layouts.admin')

@section('title', 'Show Bad Order')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
      <a href="{{ route('badOrders.show', $badOrder->id) }}" class="text-primary">Bad Order Details</a>
    </li>
    <li class="breadcrumb-item">
      <a class="text-muted">Bad Order Print</a>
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
                        <h1 class="text-center mb-10" style="font-weight: 600; letter-spacing: 2px">Bad Order</h1>
                </div>
                <div class="col-md-12 d-flex justify-content-between mt-2">
                    <div class="col-md-6 d-flex justify-content-start">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Customer:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">    
                                {{ $badOrder->customer->name }}
                            </span>
                        </div>
                    </div>
                
                    <div class="col-md-6 d-flex justify-content-end">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Date:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">
                                {{ Carbon\Carbon::parse($badOrder->date)->format('F j, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 d-flex justify-content-between mt-2">
                    <div class="col-md-6 d-flex justify-content-start">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Reference Number:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">    
                                {{ $badOrder->reference_number }}
                            </span>
                        </div>
                    </div>
                </div>     
    
                <div class="col-12 mt-10">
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
                            @foreach ($badOrder->badOrderItems as $badOrderItem)
                                @foreach ($badOrderItem->sizes as $size)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $badOrderItem->item->name }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ round($size->pivot->total, 3) }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $size->unit_of_measurement }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @money($badOrderItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @if($badOrderItem->is_discount_percentage)
                                                {{ $badOrderItem->discount }}
                                            @else
                                                @money($badOrderItem->discount 
                                                    * $size->total_quantity 
                                                    ?? 0, 'PHP')
                                            @endif
                                        </td>
                                        <td class="text-right text-xl p-0">
                                            @money(($badOrderItem->price_with_tax
                                            * (100 - $badOrderItem->discount_rate) / 100)
                                            * $size->total_quantity ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endforeach
    
                                @if($badOrderItem->quantity_by_piece)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $badOrderItem->item->name }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $badOrderItem->quantity_by_piece }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @money($badOrderItem->price_with_tax ?? 0, 'PHP')
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            @if($badOrderItem->is_discount_percentage)
                                                {{ $badOrderItem->discount }}
                                            @else
                                                @money($badOrderItem->discount 
                                                    * $badOrderItem->quantity_by_piece 
                                                    ?? 0, 'PHP')
                                            @endif
                                        </td>
                                        <td class="text-right text-xl p-0">
                                            @money(($badOrderItem->price_with_tax
                                            * (100 - $badOrderItem->discount_rate) / 100)
                                            * $badOrderItem->quantity_by_piece ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
    
                    <div class="d-flex justify-content-end align-items-center mt-5 mr-2">
                        <div class="d-flex pt-4 border-top border-dark">
                            <h4 class="text-xl font-weight-bold">Total:</h4>
                            <h4 class="text-xl ml-5">@money($badOrder->total_amount ?? 0, 'PHP')</h4>
                        </div>
                    </div>
                </div>
                <!-- end: Invoice-->
            </div>
        </div>
    </div>
    
    <div class="row justify-content-center py-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" 
                onclick="window.print();">
                <i class="icon-xl la la-receipt"></i> Print
            </button>
        </div>
    </div>
@endsection