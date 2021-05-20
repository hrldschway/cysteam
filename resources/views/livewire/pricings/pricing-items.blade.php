<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Pricing Items
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('pricingItems.create', $pricing->id) }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i> Create Pricing Item
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="{{ route(request()->route()->getName(), request()->route()->parameters()) }}" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="searchQuery" type="text" class="form-control" placeholder="Search for..."/>

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($pricingItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Discount</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pricingItems as $pricingItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if((method_exists($pricingItem->item, 'thumbnails') && $pricingItem->item->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $pricingItem->item->thumbnails()->first()->thumbnail_url }}"
                                                        class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($pricingItem->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('items.show', $pricingItem->item->id) }}">
                                                            {{ $pricingItem->item->name }}
                                                        </a>
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $pricingItem->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($pricingItem->discount ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('pricingItems.edit', [$pricing->id, $pricingItem->id]) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>
                                                <button wire:click="confirm({{ $pricingItem->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            @endforeach
                        </table>
                    @endif

                    @if(method_exists($pricingItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $pricingItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete pricing item!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.pricingItemId);
                }
            });
        });
    </script>
@endpush