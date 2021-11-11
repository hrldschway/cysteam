@extends('layouts.admin')

@section('title', 'Show Employee Benefit ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefits.index') }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Employee Benefit Details</a>
    </li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Employee Benefit Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    <!--begin::Button-->
                    <a href="{{ route('employeeBenefits.edit', $employeeBenefit->id) }}" class="btn btn-primary font-weight-bolder btn-sm">
                        <i class="icon-xl la la-pencil" text-success mr-5></i>
                    </a>

                    <form class="d-inline" action="{{ route('employeeBenefits.destroy', $employeeBenefit->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger font-weight-bolder m-2 btn-delete-employee-benefit"
                            ="submit">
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
                                            <span class="text-muted"> Employee</span>
                                        </td>
                                        <td>
                                            {{ $employeeBenefit->employee->full_name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employee Benefit Type</span>
                                        </td>
                                        <td>
                                            {{ $employeeBenefit->employeeBenefitType->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employee Share Amount</span>
                                        </td>
                                        <td>
                                            @money($employeeBenefit->employee_share_amount ?? 0, 'PHP')  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Employer Share Amount</span>
                                        </td>
                                        <td>
                                            @money($employeeBenefit->employer_share_amount ?? 0, 'PHP')  
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Based on salary</span>
                                        </td>
                                        <td>
                                            @if ($employeeBenefit->is_based_on_salary == 1)
                                            <i class="fa fa-check text-success"></i>
                                            @else
                                            <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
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
</div>
<!--end::Card-->
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-employee-benefit').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Employee Benefit!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush