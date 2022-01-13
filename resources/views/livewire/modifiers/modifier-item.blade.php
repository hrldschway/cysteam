<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Modifier Items
            </h3>
        </div>

        <div class="card-toolbar">
            <a href="{{ route('modifierItems.create', $modifier->id) }}" class="ml-3 btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Modifier Item
            </a>

            <a href="{{ route('modifierItems.createByCategory', $modifier->id) }}" class="ml-3 btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Modifier Item by Category
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                            value="{{ request()->get('search') }}" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($modifierItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th width="40%">Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($modifierItems as $modifierItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <a href="{{ route('items.show', $modifierItem->item->id) }}">
                                                    {{ $modifierItem->item->name_with_brand }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            {{ round($modifierItem->quantity, 3) }}
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            @money($modifierItem->price ?? 0, 'PHP')
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        {{-- <form class="d-inline"
                                            action="{{ route('modifierItems.destroy', [$modifier->id, $modifierItem->id]) }}"
                                            method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-clean btn-icon btn-delete-modifier-item" type="submit">
                                                <i class="la la-trash"></i>
                                            </button>
                                        </form> --}}


                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('modifierItems.edit', [$modifier->id, $modifierItem->id]) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit </span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <form action="{{ route('modifierItems.destroy', [$modifier->id, $modifierItem->id]) }}"
                                                         method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a class="btn-icon btn-delete-modifier-item navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
                                                            </a>
                                                        </form>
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
                            {{ $modifierItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-modifier-item').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Modifier Item!",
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