<div class="row">
    <div class="col-12">
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Sizes
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('items.attachSizeForm', $item->id) }}" class="btn btn-primary font-weight-bolder float-right">
                        <i class="icon-xl la la-plus" text-success mr-5></i> Attach Size
                    </a>
                </div>
            </div>

            <div class="card-body">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    @if($sizes->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th class="text-center">Unit Of Measurement</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($sizes as $size)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($size, 'thumbnails') && $size->thumbnails()->isNotEmpty()))
                                                <img src="{{ $size->thumbnails()->first()->thumbnail_url }}"
                                                    class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($size->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                            @endif
                                            
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('sizes.show', $size->id) }}">
                                                        {{ $size->name }}
                                                    </a>
                                                </span>
                                                <span class="text-muted font-weight-bold">
                                                    #{{ $size->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        {{ $size->unit_of_measurement }}
                                    </td>

                                    <td class="text-center">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <form class="d-inline" action="{{ route('items.detachSize', [$item->id, $size->id]) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    @endif

                    @if(method_exists($sizes, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $sizes->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>