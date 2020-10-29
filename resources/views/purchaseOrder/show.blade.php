@extends('layouts.admin')

@section('title', 'Show Purchase Order')

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Order Info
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
                                    {{ $purchaseOrder->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Description</span>
                                </td>
                                <td>
                                    {{ $purchaseOrder->description }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> State</span>
                                </td>
                                <td>
                                    {{ $purchaseOrder->state }}
                                </td>
                            </tr>

                            @isset($purchaseOrder->purchaseRequest)
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Request</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('purchaseRequests.show', $purchaseOrder->purchaseRequest->id) }}">{{ $purchaseOrder->purchaseRequest->name }}</a>
                                    </td>
                                </tr>
                            @endisset

                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

{{-- Purchase Order Items table --}}
<x-items-table 
    :items="$purchaseOrderItems" 
    :modelName="'PurchaseOrderItem'" 
    :columns="['medicine:name', 'supplier:name', 'quantity', 'price', 'state']" 
    :header="['routeParameters' => $purchaseOrder->id]" 
    :actionLinks="['none']"
    :hideCardToolbar="true"
/>
{{-- Purchase Order Items table --}}

@endsection
