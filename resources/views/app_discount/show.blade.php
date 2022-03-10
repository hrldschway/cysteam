@extends('layouts.admin')

@section('title', 'Show App Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('appDiscounts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">App Discount Details</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                App Discount Details
            </h3>
        </div>
        <div class="card-toolbar">
            <form class="d-inline" action="{{ route('appDiscounts.destroy', $appDiscount->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-delete-app-discount font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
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
                                    <span class="text-muted">Name</span>
                                </td>
                                <td>
                                    {{ $appDiscount->name }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Discount</span>
                                </td>
                                <td>
                                    {{ $appDiscount->discount }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Percentage</span>
                                </td>
                                <td>
                                    @if ($appDiscount->is_percentage == 1)
                                    <i class="fa fa-check text-success"></i>
                                    @else
                                    <span class="text-danger" style="font-weight: 600; font-size: 1.7rem">x</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Type</span>
                                </td>
                                <td>
                                    {{ $appDiscount->type }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-app-discount').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete App Discount!",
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