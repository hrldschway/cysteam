@extends('layouts.admin')

@section('title', 'Create Customer Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Customer Categories</a>
    </li>
@endsection

@section('content')

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Customer Category
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('customerCategories.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Customer Category
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchCustomerCategory"
                                value="{{ request()->searchCustomerCategory  }}" placeholder="Search for..." />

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
                <div class="col-md-12 table-responsive">
                    @if($customerCategories->isNotEmpty())
                    <!--begin: Datatable-->
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Customer Category</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($customerCategories as $customerCategory)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                @if($customerCategory)
                                                    {{ strToUpper(substr($customerCategory->category, 0, 3)) }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $customerCategory->category  }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        <a href="{{ route('customerCategories.show', $customerCategory->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>

                                        <a href="{{ route('customerCategories.edit', $customerCategory->id) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-edit"></i>
                                        </a>

                                        <form class="d-inline" action="{{ route('customerCategories.destroy', $customerCategory->id) }}"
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

                    @if(method_exists($customerCategories, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $customerCategories->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection


