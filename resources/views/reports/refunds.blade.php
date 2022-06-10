@extends('layouts.admin')

@section('title', 'Refunds')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
<div class="row">
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfRefunds }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Refund
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-receipt text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money( $totalRefunds ?? 0 , 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Amount of Refund
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="
    {{ route('reports.exportRefund', 
        ['filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Refunds
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>RECEIPT NUMBER</th>
                                <th>CUSTOMER</th>
                                <th>ITEM</th>
                                <th>QUANTITY</th>
                                <th>AMOUNT</th>
                                <th></th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            @foreach ($refunds as $refund)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('reports.receiptDetail', $refund->cartItem->cart->id) }}">{{ $refund->cartItem->cart->reference_number }}</a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($refund->cartItem->cart->customer)
                                                        <a href="{{ route('customers.show', $refund->cartItem->cart->customer->id) }}">{{$refund->cartItem->cart->customer->company}} ({{ $refund->cartItem->cart->customer->personnel_name }})</a>
                                                    @endif
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                   {{ $refund->cartItem->item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                   {{ $refund->quantity }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($refund->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <a href="{{ route('reports.refundShow', $refund->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                    @if(method_exists($refunds, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $refunds->links() }}
                    </div>
                @endif
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

@endsection
