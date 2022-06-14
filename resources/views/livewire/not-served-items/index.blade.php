<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Not Served Items
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search" placeholder="Search for..." />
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
                        @if($notServedItems->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th class="text-center">Count</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($notServedItems as $notServedItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($notServedItem->item)
                                                        {{ strToUpper(substr($notServedItem->item->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $notServedItem->item->id) }}">
                                                        {{ $notServedItem->item->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span>{{ $notServedItem->total }}</span>
                                    </td>

                                    <td class="text-right">
                                            <a href="{{ route('inventories.notServedItemDetails', [$notServedItem->item->id,'filter' => request()->filter,'start' => request()->start,'end' => request()->end]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
    
                        @if(method_exists($notServedItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $notServedItems->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
