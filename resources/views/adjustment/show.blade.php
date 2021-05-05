@extends('layouts.admin')

@section('title', 'Show Adjustment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.index') }}" class="text-primary">Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjustment Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            {{-- <div class="d-flex justify-content-end">
                <a href="{{ route('truckings.truckingReport', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-receipt"></i> Print
                </a>
            </div> --}}
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Adjustment Details
                        </h3>
                    </div>
                    {{-- <div class="card-toolbar">
                        <div>
                            @if ($trucking->end_at <= Carbon\Carbon::today())
                                @if ($trucking->is_closed != 1)
                                    <button wire:click="confirm({{ $trucking->id }})" type="submit" class="btn-primary form-control flex-fill">
                                        Generate Ending Inventory
                                    </button>
                                @elseif($trucking->is_closed == 1)
                                    <a href="{{ route('truckings.endingInventory', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                                        View Ending Inventory
                                    </a>
                                @endif
                            @endif
                        </div>
        
                        <a href="{{ route('truckings.edit', $trucking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>
        
                        <form class="d-inline" action="{{ route('truckings.destroy', $trucking->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div> --}}
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Transaction Type</span>
                                            </td>
                                            <td>
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    Cart
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    Purchase Order
                                                @endif
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Transaction</span>
                                            </td>
                                            <td>
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    <a href="{{ route('reports.receiptDetail', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->reference_number }}
                                                    </a>
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    <a href="{{ route('purchaseOrders.show', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->purchase_order_no }}
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                        Customer
                                                    @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                        Supplier
                                                    @endif
                                                </span>
                                            </td>
                                            <td>
                                                @if ($adjustment->partner_type == 'App\Models\Customer')
                                                    {{ $adjustment->partner->company }} 
                                                    @if (!empty($adjustment->partner->personnel_name))
                                                        - ({{ $adjustment->partner->personnel_name }}) 
                                                    @elseif (!empty($adjustment->partner->extension_name))
                                                        - ({{ $adjustment->partner->extension_name }})
                                                    @endif
                                                @elseif ($adjustment->partner_type == 'App\Models\Supplier')
                                                    {{ $adjustment->partner->name }}
                                                @endif
                                            </td>
                                        </tr>
        
                                        {{-- <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Start Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->start_at)->format('F j, Y') }}
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">End Date</span>
                                            </td>
                                            <td>
                                                {{ Carbon\Carbon::parse($trucking->end_at)->format('F j, Y') }}
                                            </td>
                                        </tr> --}}
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-12">
            @include('adjustment.adjustment_request')
        </div>
    </div>
@endsection

