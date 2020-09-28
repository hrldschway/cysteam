@extends('layouts.admin')

@section('title', 'Show Purchase Order')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Purchase Order Info</div>

                <div class="card-body">
                    {{-- Name --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

                        <div class="col-md-8">
                            <label for="name" class="col-md-9 col-form-label text-md-left">{{ $purchaseOrder->name }}</label>
                        </div>
                    </div>
                    {{-- Name --}}

                    {{-- Description --}}
                    <div class="form-group row">
                        <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

                        <div class="col-md-8">
                            <label for="description" class="col-md-9 col-form-label text-md-left">{{ $purchaseOrder->description }}</label>
                        </div>
                    </div>
                    {{-- Description --}}

                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-12">
            <!--begin::Advance Table Widget 3-->
            <div class="card card-custom gutter-b">
                <!--begin::Header-->
                <div class="card-header border-0 py-5">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label font-weight-bolder text-dark">Purchase Order Items</span>
                    </h3>
                    <div class="card-toolbar">
                        <a href="{{ route('purchaseOrderItems.create', $purchaseOrder->id) }}" class="btn btn-success font-weight-bolder font-size-sm">
                            <i class="icon-xl la la-plus" text-success mr-5></i>
                            Create Purchase Order Item
                        </a>
                    </div>
                </div>
                <!--end::Header-->

                <!--begin::Body-->
                <div class="card-body pt-0 pb-3">
                    @if($purchaseOrder->purchaseOrderItems->count())
                        <!--begin::Table-->
                        <div class="table-responsive">
                            <table class="table table-head-custom table-head-bg table-borderless table-vertical-center text-center">
                                <thead>
                                    <tr>
                                        <th>Medicine</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>&nbsp;</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                                    <tr>
                                        <td class="pl-0 py-8">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 flex-shrink-0 mr-4">
                                                    <div class="symbol-label" style="background-image: url('assets/media/stock-600x400/img-26.jpg')"></div>
                                                </div>

                                                <div>
                                                    <span class="text-dark-75 font-weight-bolder mb-1 font-size-lg">{{ $purchaseOrderItem->medicine->name }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="pl-0 py-8">
                                            {{ $purchaseOrderItem->quantity }}
                                        </td>

                                        <td class="pl-0 py-8">
                                            PHP {{ number_format($purchaseOrderItem->price, 2) }}
                                        </td>
                                    
                                        <td class="text-right pr-0">
                                            <a href="{{ route('purchaseOrderItems.edit', ['purchaseOrder' => $purchaseOrder->id, 'purchaseOrderItem' => $purchaseOrderItem->id]) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                                <i class="icon-xl la la-edit" mr-5></i>
                                            </a>
                                            
                                            <form class="d-inline" action="{{ route('purchaseOrderItems.destroy', ['purchaseOrder' => $purchaseOrder->id, 'purchaseOrderItem' => $purchaseOrderItem->id])}}" method="post">
                                                @csrf

                                                @method('DELETE')
                                                
                                                <button class="btn btn-icon btn-light btn-hover-danger btn-sm" type="submit">
                                                    <i class="icon-xl la la-trash" mr-5></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <!--end::Table-->
                    @else
                        <div class="text-center">
                            <hr>
                            <span class="h1">No purchase order item.</span>
                            <a href="{{ route('purchaseOrderItems.create', $purchaseOrder->id) }}" class="d-block mt-4 btn btn-success font-weight-bolder font-size-sm">
                                <i class="icon-xl la la-plus" text-success mr-5></i>
                                Create Purchase Order
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
