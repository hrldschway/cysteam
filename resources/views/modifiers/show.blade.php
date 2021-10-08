@extends('layouts.admin')

@section('title', 'Show Modifier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('modifiers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Modifier Details</a>
    </li>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Modifier Details
                </h3>
            </div>

            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('modifiers.edit', $modifier->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>

                @if ($modifier->modifierItems->isEmpty())
                    <form class="d-inline" action="{{ route('modifiers.destroy', $modifier->id)}}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-delete-modifier font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                @endif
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
                                        {{ $modifier->name }}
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
    
@livewire('modifiers.modifier-item', ['modifierId' => $modifier->id])

@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
                $('.btn-delete-modifier').on('click', function(e) {
                    var form =  $(this).closest("form");
                    e.preventDefault();
                    Swal.fire({
                        title: "Are you sure?",
                        text: "Delete Modifier!",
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
