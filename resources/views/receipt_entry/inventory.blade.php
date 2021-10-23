@extends('layouts.admin')

@section('title', 'Add Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.receiptEntry', [$receiptEntry->purchaseOrderItem->purchaseOrder->id]) }}" class="text-primary">Receipt Entry Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Inventory</a>
    </li>
@endsection

@section('content')
<div class="d-flex">
    <div class="col-md-7 mr-5">
        <div class="card">
            <div class="card-header">
                <h3>Create Inventory</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('receiptEntries.receiptEntryInventory') }}">
                    @csrf
                    @include('receipt_entry._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- <div class="card card-custom mb-8" style="height: 52.9rem; width: 40rem"> --}}
    <div class="card card-custom mb-8" style="height: 59.2rem; width: 40rem">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Draft List
                </h3>
            </div>
        </div>
        <div class="ml-9 mt-3">
            <h5>
                Remaining Quantity: {{ abs($receiptEntry->received_quantity - $receiptEntry->purchaseOrderItem->receiptEntryInventories()->where('purchase_price', '!=', 0)->sum('quantity')) }}
            </h5>
        </div>
        @if ($receiptEntryInventories->isNotEmpty())
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-center">Quantity</th>
                                        <th class="text-center">Lot</th>
                                        <th class="text-center">Expiration</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($receiptEntryInventories as $inventory)
                                    <tr>
                                        <td class="text-center">
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $inventory->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @if ($inventory->lot_number)
                                                        {{ $inventory->lot_number }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-center"> 
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($inventory->lot_expiration_date)
                                                        {{ date('F j, Y', strtotime($inventory->lot_expiration_date)) }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <form class="d-inline form-app-create" action="{{ route('receiptEntries.deleteReceiptEntryInventory', $inventory->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon btn-app-create" type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($receiptEntryInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $receiptEntryInventories->withQueryString()->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif
        
        @if ($freeReceiptEntryInventories->isNotEmpty())
        <hr><div class="ml-9 mt-2">
                <h5>
                    Quantity w/o Cost
                </h5>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table class="table table-separate no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-left">Quantity</th>
                                        <th class="text-left">Lot</th>
                                        <th class="text-right">Expiration</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($freeReceiptEntryInventories as $freeInventory)
                                    <tr>
                                        <td class="text-left">
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $freeInventory->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @if ($freeInventory->lot_number)
                                                        {{ $freeInventory->lot_number }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @if ($freeInventory->lot_expiration_date)
                                                        {{ date('F j, Y', strtotime($freeInventory->lot_expiration_date)) }}
                                                    @else
                                                        N/A
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <form class="d-inline form-app-create" action="{{ route('receiptEntries.deleteReceiptEntryInventory', $freeInventory->id) }}"
                                                    method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon btn-app-create" type="submit">
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($freeReceiptEntryInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $freeReceiptEntryInventories->withQueryString()->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if ($receiptEntry->received_quantity == $receiptEntry->purchaseOrderItem->receiptEntryInventories()->where('purchase_price', '!=', 0)->sum('quantity'))
            <a href="{{ route('receiptEntries.receiptEntryInventoryStore', $receiptEntry->id) }}" class="btn btn-primary m-5" data-toggle="tooltip" title="Save to Inventory"> 
                Save to Inventory
            </a>  
        @endif
    </div>
</div>

@endsection
