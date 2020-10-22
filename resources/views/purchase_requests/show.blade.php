@extends('layouts.admin')

@section('title', 'Show Purchase Request')

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Request Info
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('purchaseRequests.edit', $purchaseOrder->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

            <form class="d-inline" action="{{ route('purchaseRequests.destroy', $purchaseOrder->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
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
                                    {{  $purchaseOrder->name }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Description</span>
                                </td>
                                <td>
                                    {{  $purchaseOrder->description }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> State</span>
                                </td>
                                <td>
                                    {{  $purchaseOrder->state }}
                                </td>
                            </tr>
                            
                            @if(!empty($purchaseOrder->suppliers))
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Supplier</span>
                                    </td>
                                    <td>
                                        @foreach($purchaseOrder->suppliers as $supplier)
                                            <a href="{{ route('suppliers.show', $supplier->id) }}">{{ $supplier->name }}</a>
                                        @endforeach
                                    </td>
                                </tr>
                            @endif

                        </tbody>

                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Card-->

{{-- Items table --}}
<x-items-table :items="$purchaseOrderItems" :modelName="'PurchaseOrderItem'" :columns="['medicine:name', 'quantity', 'price', 'state']" :header="['routeParameters' => $purchaseOrder->id]" :actionLinks="['edit', 'destroy']" :actionLinkParameters="[$purchaseOrder->id]"/>
{{-- Items table --}}

@endsection
