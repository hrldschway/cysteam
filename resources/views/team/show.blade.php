@extends('layouts.admin')

@section('title', 'Show Team')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('teams.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Team Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Team Details
            </h3>
        </div>
        <div class="card-toolbar">
            <form class="d-inline" action="{{ route('teams.destroy', $team->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-delete-team font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Name</span>
                                </td>
                                <td>
                                    {{ $team->name }} 
                                </td>
                            </tr>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="col-12">
    @livewire('team.users', ['teamId' => $team->id], key(now()))
</div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-team').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Team!",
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