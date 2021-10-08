@extends('layouts.admin')

@section('title', 'Show Variant')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('variants.index') }}" class="text-primary">Overview</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Variant Details</a>
</li>
@endsection

@section('content')
<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Variant Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('variants.edit', $variant->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i>
            </a>

            <form class="d-inline" action="{{ route('variants.destroy', $variant->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-delete-variant font-weight-bolder m-2" type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer d-flex flex-col">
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
                                    {{ $variant->name }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Acronym </span>
                                </td>
                                <td>
                                    {{ $variant->acronym }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted"> Price</span>
                                </td>
                                <td>
                                    @money($variant->price ?? 0, 'PHP')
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
<div class="col-12">
    {{-- @livewire('variant.users', ['teamId' => $variant->id], key(now())) --}}
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function(e) {
            $('.btn-delete-variant').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Variant!",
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
