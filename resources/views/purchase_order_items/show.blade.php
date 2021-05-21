@extends('layouts.admin')

@section('title', 'Show Purchase Order Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.show', $purchaseOrderItem->purchaseOrder->id) }}" class="text-primary">Purchase Order</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Order Item Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">

        @if($purchaseOrderItem->state != $purchaseOrderItemStates['COMPLETED'])
        
            <a class="btn btn-danger font-weight-bolder m-2 float-right" href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                <i class="icon-xl la la-clock"></i> Pending
            </a>

            <form action="{{ route('purchaseOrderItems.completed', [$purchaseOrder->id, $purchaseOrderItem->id]) }}" method="POST">
                @csrf
                
                <button class="btn btn-success font-weight-bolder m-2 mr-5 float-right" type="submit">
                    <i class="icon-xl la la-check"></i> Complete
                </button>
            </form>
        @endif
    </div>

    {{-- Purchase Request --}}
    <div class="col-lg-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Item Info
                    </h3>
                </div>
        
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}" class="btn btn-primary font-weight-bolder">
                        <i class="icon-xl la la-plus" text-success mr-5></i> Add Comment
                    </a>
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
                                    {{-- Item --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrderItem->item->name }}
                                        </td>
                                    </tr>
                                    {{-- Item --}}
        
                                    {{-- Quantity --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Quantity</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrderItem->quantity }}
                                        </td>
                                    </tr>
                                    {{-- Quantity --}}
        
                                    {{-- Price --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Price</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrderItem->price }}
                                        </td>
                                    </tr>
                                    {{-- Price --}}
                                            
                                    {{-- State --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> State</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrderItem->state }}
                                        </td>
                                    </tr>
                                    {{-- State --}}
        
                                </tbody>
        
                            </table>
                            <!--end: Datatable-->
        
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Purchase Request --}}

    {{-- Comments --}}
    @if($purchaseOrderItem->comments->isNotEmpty())
        <div class="col-lg-12">
            <div class="card card-custom mb-10">
                
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Comments
                        </h3>
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        @foreach($purchaseOrderItem->comments as $comment)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Comment #{{ $loop->iteration }}</span>
                                                </td>
                                                <td>
                                                    {{ $comment->comment }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
    {{-- Comments --}}

</div>

@endsection
