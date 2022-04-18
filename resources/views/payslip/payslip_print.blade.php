@extends('layouts.admin')

@section('title', 'Payslip Print')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payslips.show', [$payroll->id, $payslip->id]) }}" class="text-primary">Payslip Details </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payslip Print</a>
    </li>
</div>
@endsection

@section('content')
<div class="w-100 d-flex justify-content-end">
    <x-font-family/>
</div>
{{-- <div class="DefaultClass" id="font">
    <div class="card card-custom">
        <div class="card-body">
            <!-- begin: Invoice-->
            <div class="printme">
                <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">TRUCKING OVERVIEW</h1>
            </div>
            <div class="d-flex justify-content-between" style="height: 7rem; width: 100%">
                <div class=" d-flex justify-content-between border border-dark rounded-md p-3 mr-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">TRUCKING NAME:</span>
                        <span class="text-left font-weight-bold text-xl">Details:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-right text-xl text-center">{{ $trucking->name }}</span>
                        <span class="text-right text-xl text-center">{{ $trucking->details }}</span>
                    </div>
                </div>
             
                <div class=" d-flex justify-content-between border border-dark rounded-md p-3 ml-2" style="width: 50% !important">
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-left font-weight-bold text-xl">Start Date:</span>
                        <span class="text-left font-weight-bold text-xl">End Date:</span>
                    </div>
        
                    <div class="d-flex flex-col justify-content-between">
                        <span class="text-right text-xl text-center">{{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}</span>
                        <span class="text-right text-xl text-center">{{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}</span>
                    </div>
                </div>
            </div>    
    
            <div class="d-flex justify-content-between mt-4">
                <span class="text-xl font-medium">Trucking Item</span>
                <div class="flex mx-2"> 
                    <span class="text-xl font-medium text-muted">No of Items:</span>
                    <span class="text-xl font-bold mx-2">{{ $trucking->truckingItems()->count() }}</span>
                </div>
            </div>
            <div class="col-12 border border-dark mt-2 rounded">
                <table class="table">
                    <thead>
                      <tr>
                        <th class="text-left">Item </th>
                        <th class="text-center">Quantity</th>
                        <th class="text-center">UOM</th>
                        <th class="text-right">Price</th>
                        <th class="text-right">Total</th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($trucking->truckingItems as $truckingItem)
                          @foreach ($truckingItem->sizes as $size)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $truckingItem->item->name }}  {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ round($size->pivot->total, 3) }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $size->unit_of_measurement }} ({{ $size->name }})
                                        </td>
                                        <td class="text-right p-0">
                                            @money($truckingItem->item->price_with_tax ?? 0, 'PHP')
                                        </td>
                                        <td class="text-right p-0">
                                            @money(($truckingItem->item->price_with_tax  * $truckingItem->quantity) ?? 0, 'PHP')
                                        </td>
                                    </tr>
                            @endforeach

                            @if ($truckingItem->piece_quantity > 0)
                                    <tr>
                                        <td class="text-left text-xl p-0">
                                            {{ $truckingItem->item->name }} {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ $truckingItem->piece_quantity }}
                                        </td>
                                        <td class="text-center text-xl p-0">
                                            {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                        </td>
                                        <td class="text-right p-0">
                                            @money($truckingItem->item->price_with_tax ?? 0, 'PHP')
                                        </td>
                                        <td class="text-right p-0">
                                            @money(($truckingItem->item->price_with_tax  * $truckingItem->quantity) ?? 0, 'PHP')
                                        </td>
                                    </tr>
                            @endIf
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-end mt-2">
                <span class="text-xl font-medium text-muted">Total Trucking Amount</span>
                <span class="text-xl font-bold mx-2">@money($trucking->value_of_items ?? 0, 'PHP' )</span>
            </div>
            <div class="mt-4">
                <span class="text-xl font-medium">Trucking Agent</span>
            </div>
            <div class="mt-2">
                <div class="border border-dark rounded-md p-5 mr-2 d-flex flex-col" style="height: auto; width: 100%;">
                    <table class="table">
                        <thead>
                          <tr>
                            <th class="text-left">Agent</th>
                            <th class="text-center">Job Description</th>
                          </tr>
                        </thead>
                        <tbody>
                            @foreach ($trucking->employees as $agent)
                                <tr>
                                    <td class="text-left p-0">
                                        {{ $agent->first_name . ' ' . $agent->last_name }}
                                    </td>
                                    <td class="text-center p-0">
                                        {{ $agent->pivot->job_description }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- end: Invoice-->
        </div>
    </div>
</div> --}}
<!--end::Card-->
<!-- begin: Invoice action-->
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-12">
        <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
    </div>
</div>
<!-- end: Invoice action-->
@endsection