@extends('layouts.admin')

@section('title', 'Trucking Report')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="text-primary">Trucking Ending Inventory</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Trucking Report</a>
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
                <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">TRUCKING REPORT</h1>
            </div>
    
            <div class="">
                <span class="text-xl font-medium">Trucking Details</span>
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
    
            <div class="mt-4">
                <span class="text-xl font-medium">Trucking Item</span>
            </div>
            <div class="col-12 border border-dark mt-2 rounded">
                <table class="table">
                    <thead>
                      <tr>
                        <th class="text-left">Item </th>
                        <th class="text-center">Qty</th>
                        <th class="text-center">Ending Inventory</th>
                        <th class="text-center">Qty Sold</th>
                        <th class="text-center">Cart Qty Sold</th>
                        <th class="text-center">Cost</th>
                        <th class="text-center">AQS</th>
                        <th class="text-center">ACQS</th>
                        <th class="text-center">Difference</th>
                      </tr>
                    </thead>
                    <tbody>
                        @foreach ($trucking->truckingItems as $truckingItem)
                        <tr>
                            <td class="text-left p-0">
                                <span>
                                    {{ $truckingItem->item->name }} {{ $truckingItem->item->brand ? '(' . $truckingItem->item->brand->name . ')' : '' }}
                                </span>
                            </td>
    
                            <td class="align-middle">
                                <div class="text-center">
                                    <span>{{ $truckingItem->quantity }}</span>
                                </div>
                            </td>
    
                            <td class="align-middle font-weight-bolder d-flex-inline">
                                @if ($truckingItem->is_ended != 1)
                                    @livewire('trucking.trucking-item.trucking-item-data', 
                                        ['truckingItemId' => $truckingItem->id,
                                        'columnName' => 'ending_inventory',
                                        'value' => $truckingItem->ending_inventory, 
                                        'truckingId' => $trucking->id,
                                        'page' => request()->page],
                                        key('truckingItem-' . $truckingItem->id . '-ending_inventory'))
                                @else
                                    <div class="text-center">
                                        <span>{{ $truckingItem->ending_inventory }}</span>
                                    </div>
                                @endif
                            </td>
    
                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    <span>{{ $truckingItem->actual_quantity }}</span>
                                </div>
                            </td>
    
                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    <span>{{ $truckingItem->cart_sold_quantity }}</span>
                                </div>
                            </td>
    
                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    @money(($truckingItem->item->purchase_price) * ($truckingItem->quantity) ?? 0, 'PHP')
                                </div>
                            </td>
                            
                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    @money($truckingItem->actual_quantity * $truckingItem->item->price_with_tax ?? 0, 'PHP')
                                </div>
                            </td>

                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    @money($truckingItem->cart_sold_quantity * $truckingItem->item->price_with_tax ?? 0, 'PHP')
                                </div>
                            </td>

                            <td class="align-middle font-weight-bolder d-flex-inline">
                                <div class="text-center">
                                    @if ($truckingItem->difference < 0)
                                        <span class="text-danger">@money($truckingItem->difference ?? 0, 'PHP')</span>
                                    @elseif ($truckingItem->difference == 0)
                                        <span>@money($truckingItem->difference ?? 0, 'PHP')</span>
                                    @else
                                        <span class="text-success">@money($truckingItem->difference ?? 0, 'PHP')</span>
                                    @endif
                                </div>
                            </td>
                          </tr>
                        @endforeach
                    </tbody>
                </table>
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
</div>

<!--end::Card-->
<!-- begin: Invoice action-->
<div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
    <div class="col-md-12">
        <button type="button" class="btn btn-primary font-weight-bold float-right mx-2" onclick="window.print();"><i class="icon-xl la la-receipt"></i> Print</button>
    </div>
</div>
<!-- end: Invoice action-->
@endsection