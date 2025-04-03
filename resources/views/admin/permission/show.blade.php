@extends('layouts.admin')

@section('title', 'Show Permission')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('admin.permissions.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Permission Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Permission Details
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Permission:</span>
                                </td>
                                <td>
                                    {{ $permission->name }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Roles
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('admin.permissions.add-role', $permission->id) }}" class="btn btn-sm btn-primary">
                <i class="flaticon-add icon-md" text-success mr-5></i>Add Role
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <thead>
                            <th>Role</th>
                            <th></th>
                        </thead>

                        <tbody>
                            @foreach ($roles as $role)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center mt-2">
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $role->name  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('admin.permissions.remove-role', [$permission->id, $role->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                            <span class="navi-text">Remove Role</span>
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-center">
                        {{ $roles->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
