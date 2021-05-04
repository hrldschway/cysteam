@extends('layouts.admin')

@section('title', 'Adjustments')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Adjustments</a>
</li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Adjustments
            </h3>
        </div>
    </div>
    <div class="card-body">
        @if ($adjustments->isNotEmpty())
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchLot"
                                value="{{ request()->get('searchLot') }}" placeholder="Search for..." />

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($adjustments->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Transaction</th>
                                <th>Transaction Type</th>
                                <th>Partner</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($adjustments as $adjustment)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        {{-- <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    {{ strToUpper(substr($adjustment->transaction->reference_number, 0, 3)) }}
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    {{ strToUpper(substr($adjustment->transaction->purchase_order_no, 0, 3)) }}
                                                @endif
                                            </div>
                                        </div> --}}
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{-- {{ $lot->lot_number }} --}}
                                                @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                    <a href="{{ route('reports.receiptDetail', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->reference_number }}
                                                    </a>
                                                @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                    <a href="{{ route('purchaseOrders.show', $adjustment->transaction->id) }}">
                                                        {{ $adjustment->transaction->purchase_order_no }}
                                                    </a>
                                                @endif
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($adjustment->transaction_type == 'App\Models\Cart')
                                                <a href="{{ route('cart.details', $adjustment->transaction->id) }}">
                                                    Cart
                                                </a>
                                            @elseif ($adjustment->transaction_type == 'App\Models\PurchaseOrder')
                                                <a href="{{ route('purchaseOrders.show', $adjustment->transaction->id) }}">
                                                    Purchase Order
                                                </a>
                                            @endif
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <div class="ml-3">
                                        <span class="line-height-sm d-block pb-2">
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
                                        </span>
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="btn btn-sm btn-clean btn-icon" title="Adjustment Requests">
                                            <i class="la la-eye"></i>
                                        </a>
                                        {{-- <a href="{{ route('lots.edit', $lot->id) }}"
                                            class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                            <i class="la la-edit"></i>
                                        </a>

                                        <form class="d-inline" action="{{ route('lots.destroy', $lot->id)}}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </form> --}}
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $adjustments->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
