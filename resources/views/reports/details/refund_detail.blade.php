@extends('layouts.admin')

@section('title', 'Show Customer')

@section('content')

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Refund Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Receipt Number</span>
                                </td>
                                <td>
                                    {{ $refund->cartItem->cart->reference_number }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Customer</span>
                                </td>
                                <td>
                                    @if ($refund->cartItem->cart->customer)
                                        {{$refund->cartItem->cart->customer->company}} ({{ $refund->cartItem->cart->customer->personnel_name }})
                                    @endif
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Item</span>
                                </td>
                                <td>
                                    {{ $refund->cartItem->item->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Quantity</span>
                                </td>
                                <td>
                                    {{ $refund->quantity }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Amount</span>
                                </td>
                                <td>
                                    @money($refund->amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Remarks</span>
                                </td>
                                <td>
                                    {{ $refund->remarks }}
                                </td>
                            </tr>
                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

