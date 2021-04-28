@extends('layouts.admin')

@section('title', 'Supplier Item Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierItems.show', [$supplier->id, $supplierItem->id]) }}" class="text-primary">Supplier Item Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Item Discounts</a>
    </li>
@endsection

@section('content')
<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Supplier Item Discounts
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('supplierItemDiscounts.create', [$supplier->id, $supplierItem->id]) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Supplier Item Discounts
                </a>
            </div>
        </div>
    
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        {{-- @if($warehouses->isNotEmpty()) --}}
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Discount</th>
                                    <th class="text-center">Percentage</th>
                                    <th class="text-center">Description</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($supplierItem->supplierItemDiscounts as $supplierItemDiscount)
                                <tr>
                                    <td class="text-left">
                                        {{ $supplierItemDiscount->discount  }}
                                    </td>

                                    <td class="text-center">
                                        @if ($supplierItemDiscount->is_percentage == 1)
                                        <i class="fa fa-check text-success"></i>
                                        @else
                                        <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $supplierItemDiscount->description }}
                                    </td>
    
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('supplierItemDiscounts.show', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            <a href="{{ route('supplierItemDiscounts.edit', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <form class="d-inline" action="{{ route('supplierItemDiscounts.destroy', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- @endif --}}
    
                        @if(method_exists($supplierItemDiscounts, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $supplierItemDiscounts->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection