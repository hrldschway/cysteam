@extends('layouts.admin')

@section('title', 'Show Chart Of Account')

@section('content')<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Chart Of Account
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('chartOfAccounts.edit', $chartOfAccount->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('chartOfAccounts.destroy', $chartOfAccount->id)}}" method="post">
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
                                    {{ $chartOfAccount->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Code</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->code }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Is Payable</span>
                                </td>
                                <td>
                                    @if ($chartOfAccount->is_payable == 1)
                                        Yes
                                    @else
                                        No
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
<!--end::Card-->

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Account Title
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('chartOfAccounts.accountTitleCreate', $chartOfAccount->id) }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Create Account Title
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        @if ($accountTitles->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchAccountTitle" value="{{ request()->get('searchAccountTitle') }}" placeholder="Search for..."/>

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($accountTitles->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Code</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($accountTitles as $accountTitle)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($accountTitle->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $accountTitle->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->code }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('chartOfAccounts.show', [$accountTitle->id]) }}" class="btn btn-sm btn-clean btn-icon" title="View details"> 
                                                <i class="la la-eye"></i> 
                                            </a>

                                            <a href="{{ route('chartOfAccounts.accountTitleEdit', [$chartOfAccount->id, $accountTitle->id]) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details"> 
                                                <i class="la la-edit"></i> 
                                            </a>
                                        
                                            <form class="d-inline" action="{{ route('chartOfAccounts.deleteAccountTitle', [$chartOfAccount->id, $accountTitle->id])}}" method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon"
                                                    type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $accountTitles->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


@endsection

