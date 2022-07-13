<div>
    <div class="card card-custom mb-10">
        <div class="card-header w-100 d-flex justify-content-between">
            <div class="card-title">
                <h3 class="card-label">
                    Item Inventory Movement
                </h3>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-end">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="filterByInterval" name="interval" id="interval"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach ($intervals as $interval)
                                <option value="{{ $interval }}">{{ $interval }}</option>
                            @endforeach
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Interval
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                            value="{{ request()->get('search') }}" placeholder="Search for..."
                            />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($itemInventoryMovements->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Interval</th>
                                    <th>Created at</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($itemInventoryMovements as $itemInventoryMovement)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($itemInventoryMovement->item->name, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $itemInventoryMovement->item->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $itemInventoryMovement->date_filter }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ date('F j, Y', strtotime($itemInventoryMovement->created_at)) }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $itemInventoryMovements->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#interval').on('change', function (e) {
            @this.set('filterByInterval', e.target.value);
        });

        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "Please be sure that there are no important transaction/s remaining!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete supplier!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.deleteSupplier(event.detail.supplierId);
                }
            });
        });
    </script>
@endpush
