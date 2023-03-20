@extends('layouts.admin')

@section('title', 'Inventory Withdrawal Print')

@section('breadcrumb-items')
<div class="flex no-printme">
    <li class="breadcrumb-item">
      <a href="{{ route('inventoryWithdrawals.show', $inventoryWithdrawal->id) }}" class="text-primary">Inventory Withdrawal Details</a>
    </li>
    <li class="breadcrumb-item">
      <a class="text-muted">Inventory Withdrawal Print</a>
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
                <div class="printme">
                        <h1 class="text-center mb-10" style="font-weight: 600; letter-spacing: 2px">Inventory Withdrawal</h1>
                </div>
                <div class="col-md-12 d-flex justify-content-between mt-2">
                    <div class="col-md-6 d-flex justify-content-start">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Employee:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">    
                                {{ $inventoryWithdrawal->employee->first_name . ' ' . $inventoryWithdrawal->employee->last_name }}
                            </span>
                        </div>
                    </div>
                
                    <div class="col-md-6 d-flex justify-content-end">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Description:</span>
                        </div>
            
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">
                                {{ $inventoryWithdrawal->description }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 d-flex justify-content-between mt-2">
                    <div class="col-md-6 d-flex justify-content-start">
                        <div class="d-flex flex-col justify-content-center">
                            <span class="text-left font-weight-bold text-xl">Date:</span>
                        </div>
                        @if($inventoryWithdrawal->date)
                        <div class="d-flex flex-col justify-content-center ml-5">
                            <span class="text-right text-xl border-bottom border-dark">   
                                {{ Carbon\Carbon::parse($inventoryWithdrawal->date)->format('F j, Y') }}
                            </span>
                        </div>
                        @endIf
                    </div>
                </div>     
    
                <div class="col-12 mt-10">
                    <table class="table">
                        <thead>
                        <tr>
                            <th class="text-left">Item </th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Cost</th>
                            <th class="text-center">Total Cost</th>
                            <th class="text-center">Price</th>
                            <th class="text-right">Total Sales</th>
                        </tr>
                        </thead>
                        <tbody>
                            @foreach ($inventoryWithdrawal->inventoryWithdrawalItems as $inventoryWithdrawalItem)
                                <tr>
                                    <td class="text-left text-xl p-0">
                                        {{ $inventoryWithdrawalItem->item->name }}
                                    </td>
                                    <td class="text-center text-xl p-0">
                                        {{ $inventoryWithdrawalItem->quantity }}
                                    </td>
                                    <td class="text-center text-xl p-0">
                                        @money($inventoryWithdrawalItem->cost ?? 0, 'PHP')
                                    </td>
                                    <td class="text-center text-xl p-0">
                                        @money($inventoryWithdrawalItem->amount ?? 0, 'PHP')
                                    </td>
                                    <td class="text-center text-xl p-0">
                                        @money($inventoryWithdrawalItem->price ?? 0, 'PHP')
                                    </td>
                                    <td class="text-right text-xl p-0">
                                        @money($inventoryWithdrawalItem->sales ?? 0, 'PHP')
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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