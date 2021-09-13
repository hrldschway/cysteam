@extends('layouts.admin')

@section('title', 'Refunds')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')

<!--begin::Card-->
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
                                                    <a href="{{ route('customers.show', $refund->cartItem->cart->customer->id) }}">{{$refund->cartItem->cart->customer->company}} ({{ $refund->cartItem->cart->customer->personnel_name }})</a>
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
