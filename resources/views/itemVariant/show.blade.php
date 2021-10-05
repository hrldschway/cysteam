@extends('layouts.admin')

@section('title', 'Show Item Variant')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('items.show', $item->id) }}" class="text-primary">Item Details</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Item Variant Details</a>
</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Item Variant Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <div class="card-toolbar">
                            <a href="{{ route('itemVariants.edit', [$item->id, $itemVariant->id]) }}"
                                class="btn btn-primary font-weight-bolder m-2">
                                <i class="icon-xl la la-pencil" text-success mr-5></i>
                            </a>

                            <form class="d-inline" action="{{ route('itemVariants.destroy',
                                [$item->id, $itemVariant->id])}}" method="post">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger font-weight-bolder m-2 btn-delete-item-variant" type="submit">
                                    <i class="icon-xl la la-trash"></i>
                                </button>
                            </form>
                        </div>
                        <!--end::Button-->
                    </div>
                </div>

                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table class="table table-separate table-head-custom table-checkable
                                    dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Name</span>
                                            </td>
                                            <td>
                                                {{ $itemVariant->variant->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Quantity</span>
                                            </td>
                                            <td>
                                                {{ $itemVariant->quantity }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Price</span>
                                            </td>
                                            <td>
                                                @money($itemVariant->price ?? 0, 'PHP')
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Cost</span>
                                            </td>
                                            <td>
                                                @money($itemVariant->cost ?? 0, 'PHP')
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

            @livewire('item-ingredients.show', ['itemVariantId' => $itemVariant->id])
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
                $('.btn-delete-item-variant').on('click', function(e) {
                    var form =  $(this).closest("form");
                    e.preventDefault();
                    Swal.fire({
                        title: "Are you sure?",
                        text: "Delete variant item!",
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
