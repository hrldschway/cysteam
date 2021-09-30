@extends('layouts.admin')

@section('title', 'Show Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Supplier Details</a>
    </li>
@endsection

@section('content')
    <div class="row mb-10">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Supplier Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-primary font-weight-bolder m-2">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>

                        <form class="d-inline" action="{{ route('suppliers.destroy', $supplier->id)}}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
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
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Name</span>
                                            </td>
                                            <td>
                                                {{ $supplier->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Email</span>
                                            </td>
                                            <td>
                                                {{ $supplier->email }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Address</span>
                                            </td>
                                            <td>
                                                {{ $supplier->address }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Contact Number</span>
                                            </td>
                                            <td>
                                                {{ $supplier->contacts}}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> TIN</span>
                                            </td>
                                            <td>
                                                {{ $supplier->tin }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Mode of Payment</span>
                                            </td>
                                            <td>
                                                {{ $supplier->mode_of_payment}}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Terms</span>
                                            </td>
                                            <td>
                                                {{ $supplier->terms}}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Principal</span>
                                            </td>
                                            <td>
                                                @if ($supplier->is_principal == 1)
                                                    Yes
                                                @else
                                                    No
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Withholding Tax</span>
                                            </td>
                                            <td>
                                                {{ $supplier->withholding_tax }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Vat Type</span>
                                            </td>
                                            <td>
                                                {{ $supplier->vat_type }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Vatable</span>
                                            </td>
                                            <td>
                                                @if ($supplier->is_vatable == 1)
                                                    Yes
                                                @else
                                                    No
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Documents: </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('medias.show', ['suppliers', $supplier->id]) }}" class="btn-link"> View Supporting Documents </a>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> User Account: </span>
                                            </td>
                                            <td>
                                                @if($supplier->user)
                                                    <div class="row justify-content-between">
                                                        <a href="{{ route('users.show', $supplier->user->id) }}"
                                                            class="ml-4 mt-2 btn-link">
                                                            {{ $supplier->user->email }}
                                                        </a>
    
                                                        <div class="mr-4">
                                                            <a href="{{ route('suppliers.attachUserForm', $supplier->id) }}"
                                                                class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                                data-title="Change User">
                                                                <i class="la la-edit"></i>
                                                            </a>
    
                                                            <a href="{{ route('suppliers.detachUser', $supplier->id) }}" class="btn-link">
                                                                <button class="btn btn-sm btn-danger btn-icon" type="submit" data-toggle="tooltip" title='Detach User'>
                                                                    <i class="la la-trash"></i>
                                                                </button>
                                                            </a>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="row justify-content-end mr-3">
                                                        <a href="{{ route('suppliers.attachUserForm', $supplier->id) }}"
                                                            class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip"
                                                            data-title="Attach User">
                                                            <i class="la la-plus"></i>
                                                        </a>
                                                    </div>
                                                @endif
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
        </div>

        <div class="col-md-4">
            <div class="card card-custom ">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Purchase Discounts
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <a href="{{ route('supplierDiscounts.index', $supplier->id) }}" class="btn btn-sm btn-primary">
                            Manage Discount
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <thead>
                                        <th class="text-left">Discount</th>
                                        <th class="text-center">Percentage</th>
                                        <th class="text-right">Description</th>
                                    </thead>
                                    <tbody>
                                        @foreach ( $supplier->supplierDiscounts as $supplierDiscount)
                                            <tr>
                                                <td class="text-left">
                                                    {{ $supplierDiscount->discount }}
                                                </td>
                                                <td class="text-center">
                                                    @if ($supplierDiscount->is_percentage == 1)
                                                    <i class="fa fa-check text-success"></i>
                                                    @else
                                                    <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                                    @endif
                                                </td>
                                                <td class="text-right">
                                                    {{ $supplierDiscount->description }}
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                                <!--end: Datatable-->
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
    </div>

    @livewire('supplier-items.index', ['supplierId' => $supplier->id])
    @livewire('supplier.purchase-orders', ['supplierId' => $supplier->id])
@endsection
