@extends('layouts.admin')

@section('title', 'Supplier Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Discounts</a>
    </li>
@endsection

@section('content')
<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Supplier Discounts of {{ $supplier->name }}
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('suppliers.supplierDiscountCreate', $supplier->id) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Supplier Discounts
                </a>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
    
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
                                @foreach($supplier->supplierDiscounts as $supplierDiscount)
                                <tr>
                                    <td class="text-left">
                                        {{ $supplierDiscount->discount  }}
                                    </td>

                                    <td class="text-center">
                                        @if ($supplierDiscount->is_percentage == 1)
                                            Yes
                                        @else
                                            No
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $supplierDiscount->description }}
                                    </td>
    
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('suppliers.supplierDiscountShow', [$supplier->id, $supplierDiscount->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            <a href="{{ route('suppliers.supplierDiscountEdit', [$supplier->id, $supplierDiscount->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <form class="d-inline" action="{{ route('suppliers.supplierDiscountDestroy', [$supplier->id, $supplierDiscount->id]) }}"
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
    
                        @if(method_exists($supplierDiscounts, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $supplierDiscounts->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection