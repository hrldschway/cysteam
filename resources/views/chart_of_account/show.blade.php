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
                                    <span class="text-muted"> Code</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->code }}
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Description</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->name }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Account Type</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->account_type }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Financial Statement Classification</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->financial_statement_classification }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Notes Classification</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->notes_classification }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Account Number</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->account_number }} 
                                </td>
                            </tr>

                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Module</span>
                                </td>
                                <td>
                                    {{ $chartOfAccount->module }} 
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
            <a href="{{ route('chartOfAccounts.accountTitleCreate', $chartOfAccount->id) }}" class="btn btn-primary">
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
                                    <th>Code</th>
                                    <th>Description</th>
                                    <th>Account Type</th>
                                    <th>FS Classification</th>
                                    <th>Notes Classification</th>
                                    <th>Account Number</th>
                                    <th>Module</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($accountTitles as $accountTitle)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($accountTitle->name, 0, 3)) }}
                                                    </div>
                                                 </div>
    
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $accountTitle->code }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->name }}
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->account_type }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->financial_statement_classification }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->notes_classification }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->account_number }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $accountTitle->module }}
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

