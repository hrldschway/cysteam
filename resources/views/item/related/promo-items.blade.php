<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">Promo Items</h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('items.attachPromoItemForm', $item->id) }}" class="btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i> Add Promo Item
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="{{ route(request()->route()->getName(), request()->route()->parameters()) }}" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchPromoItem" 
                                value="{{ request()->searchPromoItem }}" placeholder="Search promo item."/>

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
                <div class="col-md-12 table-responsive">
                    @if($promoItems->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($promoItems as $promoItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($promoItem->thumbnails()->isNotEmpty())
                                                    <img src="{{ $promoItem->thumbnails()->first()->thumbnail_url }}" style="height: 50px"
                                                        class="img-thumbnail text-center" alt="{{ $item->name }} photo.">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($promoItem->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $promoItem->id) }}">
                                                        {{ $promoItem->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $promoItem->pivot->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-inline-flex">
                                                <a href="{{ route('items.show', $promoItem->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>

                                                <a href="{{ route('items.attachPromoItemForm', [$item, $promoItem->id]) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-pencil"></i>
                                                </a>
                                                
                                                <form class="d-inline" action="{{ route('items.detachPromoItem', 
                                                    [$item->id, $promoItem->id]) }}" method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-sm btn-clean btn-icon" type="submit" data-toggle="tooltip" title='Detach Promo Item'>
                                                        <i class="la la-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($promoItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $promoItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
