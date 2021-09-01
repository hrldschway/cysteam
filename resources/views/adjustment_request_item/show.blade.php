@extends('layouts.admin')

@section('title', 'Show Adjustment Request Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $adjustment->partner->id) }}" class="text-primary">Customer</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="text-primary">Adjustment Details</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', [$adjustment->id, $adjustmentRequest->id]) }}" class="text-primary">Adjustment Request Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjustment Request Item Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Adjustment Request Item Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <form class="d-inline" action="{{ route('adjustmentRequestItems.destroy', [$adjustment->id, $adjustmentRequest->id, $adjustmentRequestItem->id]) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                    </div>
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
                                                <span class="text-muted">Item</span>
                                            </td>
                                            <td>
                                                {{ $adjustmentRequestItem->item->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Quantity</span>
                                            </td>
                                            <td>
                                                {{ round($adjustmentRequestItem->quantity, 2) }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Price</span>
                                            </td>
                                            <td>
                                                @money($adjustmentRequestItem->price ?? 0, 'PHP')
                                            </td>
                                        </tr>
        
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Amount</span>
                                            </td>
                                            <td>
                                                @money($adjustmentRequestItem->amount ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">Description</span>
                                            </td>
                                            <td>
                                                {{ $adjustmentRequestItem->description }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

