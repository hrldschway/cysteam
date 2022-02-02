<div class="card card-custom  mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item Counterparts
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('items.attachItemCounterparts', $item->id) }}" 
                class="btn btn-primary float-right">
                <i class="icon-xl la la-plus"></i> Attach Item Counterpart
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row px-3">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" name="searchItem" placeholder="Search for..." />
    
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
                    @if ($itemCounterparts->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($itemCounterparts as $itemCounterpart)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($itemCounterpart->counterpart->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $itemCounterpart->counterpart->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="text-right">
                                                <form method="POST" class="d-inline" action="{{ route('items.detachItemCounterpart', [$item->id, $itemCounterpart->id]) }}">
                                                    @csrf

                                                    <input name="_method" type="hidden" value="DELETE">
                                                    <button type="submit" class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title='Delete'><i class="la la-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $itemCounterparts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>