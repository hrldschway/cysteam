@extends('layouts.admin')

@section('title', 'Vendor')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Vendors</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Vendors
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('vendors.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Vendor
            </a>
        </div>
    </div>

    <div class="card-body col-12">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" value="{{ request()->search }}" placeholder="Search for..."/>
                            
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if($vendors->isNotEmpty())
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Vendor Name</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($vendors as $vendor)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $vendor->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        <a href="{{ route('vendors.show', $vendor->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>

                                        <a href="{{ route('vendors.edit', $vendor->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-edit"></i>
                                        </a>

                                        <form class="d-inline" action="{{ route('vendors.destroy', $vendor->id)}}"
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
                    @endif

                    @if(method_exists($vendors, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $vendors->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


