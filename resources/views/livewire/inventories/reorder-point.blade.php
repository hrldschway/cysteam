<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Items Reorder Point Monitoring
            </h3>
        </div>
    </div>

    <div class="card-body col-12">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model="sort" name="sort-select" id="sort-select"
                            class="form-control searchable-select">
                            <option value="<=-asc">Below reorder point (Lowest to highest)</option>
                            <option value="<=-desc">Below reorder point (Highest to lowest)</option>
                            <option value=">-asc">Above reorder point (Lowest to highest)</option>
                            <option value=">-desc">Above reorder point (Highest to lowest)</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Sort
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div wire:loading class="col-md-12 mt-8">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                <span class="text-dark-75 text-xl">Loading...</span>
            </div>
        </div>
        <div wire:loading.remove class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if($reorderPointItems->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <th>Item</th>
                                <th>Stocks</th>
                                <th>Reorder Point</th>
                                <th>Difference</th>
                            </thead>

                            <tbody>
                                @foreach($reorderPointItems as $reorderPointItem)
                                    <tr>
                                        <td style="width: 50%">
                                            <div class="d-flex align-items-center">
                                                @if($reorderPointItem->item->file)
                                                    <img src="{{ $reorderPointItem->item->file->url }}"
                                                        class="img-thumbnail img-fluid text-center" 
                                                        style="min-height: 50px; min-width: 50px;
                                                        max-height: 50px; max-width: 50px;
                                                        object-fit:cover">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label text-md">
                                                            {{ getNameInitials($reorderPointItem->item->name) }}
                                                        </div>
                                                    </div>
                                                @endif

                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $reorderPointItem->item->id) }}">
                                                        {{ $reorderPointItem->item->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if ($reorderPointItem->quantity <= $reorderPointItem->item->reorder_point)
                                                <span class="text-danger">
                                                    {{ formattedNumber($reorderPointItem->quantity) }}
                                                </span>
                                            @else
                                                <span class="text-success">
                                                    {{ formattedNumber($reorderPointItem->quantity) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ formattedNumber($reorderPointItem->item->reorder_point) }}
                                        </td>

                                        <td>
                                            @php
                                                $diff = $reorderPointItem->quantity - $reorderPointItem->item->reorder_point;
                                            @endphp
                                            {{ formattedNumber($diff, 3) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($reorderPointItems, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $reorderPointItems->links() }}
                            </div>
                        @endif
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                        <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                @else
                                    <span class="text-lg text-dark mt-5">There are currently no inventories.</span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderSortSelect();

            function renderSortSelect()
            {
                $('#sort-select').select2({
                    placeholder: 'Select sort.',
                    width: '100%',
                    allowClear: false,
                });

                $('#sort-select').on('change', function(event) {
                    @this.set('sort', event.target.value);
                });
            }
        });
    </script>
@endpush