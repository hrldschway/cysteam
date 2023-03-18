@extends('layouts.admin')

@section('title', 'Show Inventory Withdrawal Group')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawalGroups.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Inventory Withdrawal Group Details</a>
    </li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Inventory Withdrawal Group Details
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
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $inventoryWithdrawalGroup->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Total Amount</span>
                                </td>
                                <td>
                                    @money($inventoryWithdrawalGroup->total_amount ?? 0, 'PHP')
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Total Sales</span>
                                </td>
                                <td>
                                    @money($inventoryWithdrawalGroup->total_sales ?? 0, 'PHP')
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
<!--end::Card-->

<div class="col-lg-12">
    @include('inventory_withdrawal_group.inventory_withdrawals')
</div>

@endsection
