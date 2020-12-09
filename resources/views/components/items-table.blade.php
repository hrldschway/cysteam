<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $header()['cardTitle'] }}
            </h3>
        </div>
        @if(!$hideCardToolbar)
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route($header()['routeName'], $header()['routeParameters']) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> {{ $header()['routeText'] }}
                </a>
                <!--end::Button-->
            </div>
        @endif
    </div>

    <div class="card-body">
        @if($listMode == 'multiple')
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search{{ $modelName }}" value="{{ request()->get('search' . $modelName) }}" placeholder="Search for..."/>

                                @foreach($appendedRequests as $key => $value)
                                    <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                @endforeach

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($items->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    @foreach($columns as $column)
                                        <th>
                                            @if(strpos($column, ':'))
                                                {{ str_replace('_', ' ', str_replace(':', ' ', $column)) }}
                                            @else
                                                {{ str_replace('_', ' ', $column) }}
                                            @endif
                                        </th>
                                    @endforeach
                                    @if(count($actionLinks) && !in_array('none', $actionLinks))
                                        @if(count($columns) > 4)
                                            <th style="width: 13%;"></th>
                                        @else
                                            <th></th>
                                        @endif
                                    @endif
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        @foreach($columns as $column)
                                            @if (strpos($column, ':'))
                                                @isset($item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))})
                                                    @if ($item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))} === true)
                                                        <td class="text-center">
                                                            <i class="la la-check"></i>
                                                        </td>
                                                    @elseif ($item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))} == false)
                                                        <td class="text-center">
                                                            <i class="la la-remove"></i>
                                                        </td>
                                                    @else
                                                        <td>
                                                            <div class="d-flex align-items-center">

                                                                @if($loop->first)
                                                                    @if ((method_exists($item, 'thumbnails') && $item->thumbnails()->isNotEmpty()) || (method_exists($item->{strtok($column, ':')}, 'thumbnails') && $item->{strtok($column, ':')}->thumbnails()->isNotEmpty()))
                                                                        @if (strpos($column, ':'))
                                                                            <img src="{{ Storage::url($item->{strtok($column, ':')}->thumbnails()->first()->id . '/conversions/thumbnail/' . $item->{strtok($column, ':')}->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center" style="height: 50px">
                                                                        @else
                                                                            <img src="{{ Storage::url($item->thumbnails()->first()->id . '/conversions/thumbnail/' . $item->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center" style="height: 50px">
                                                                        @endif
                                                                    @else
                                                                        <div class="symbol symbol-50 symbol-light-success">
                                                                            <div class="symbol-label font-size-h5">
                                                                                @if (strpos($column, ':'))
                                                                                    {{ strToUpper(substr($item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))}, 0, 3)) }}
                                                                                @else
                                                                                    {{ strToUpper(substr($item->$column, 0, 3)) }}
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif
                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                        @if(Route::has(Str::plural(strtok($column, ':')) . '.show'))
                                                                            <a href="{{ route(Str::plural(strtok($column, ':')) . '.show', $item->{strtok($column, ':')}->id) }}">
                                                                                {{ $item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))} }}
                                                                            </a>
                                                                        @else
                                                                            {{ $item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))} }}
                                                                        @endif
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    @endif
                                                @else
                                                   <td> The attribute does not exists. </td>
                                                @endisset
                                            @else
                                                @isset($item->$column)
                                                    @if ($item->$column === true)
                                                        <td class="text-center">
                                                            <i class="la la-check text-success"></i>
                                                        </td>
                                                    @elseif ($item->$column === false)
                                                        <td class="text-center">
                                                            <i class="la la-remove text-danger"></i>
                                                        </td>
                                                    @else
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                @if($loop->first)
                                                                    @if ((method_exists($item, 'thumbnails') && $item->thumbnails()->isNotEmpty()) || (method_exists($item->{strtok($column, ':')}, 'thumbnails') && $item->{strtok($column, ':')}->thumbnails()->isNotEmpty()))
                                                                        @if (strpos($column, ':'))
                                                                            <img src="{{ Storage::url($item->{strtok($column, ':')}->thumbnails()->first()->id . '/conversions/thumbnail/' . $item->{strtok($column, ':')}->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center" style="height: 50px">
                                                                        @else
                                                                            <img src="{{ Storage::url($item->thumbnails()->first()->id . '/conversions/thumbnail/' . $item->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center" style="height: 50px">
                                                                        @endif
                                                                    @else
                                                                        <div class="symbol symbol-50 symbol-light-success">
                                                                            <div class="symbol-label font-size-h5">
                                                                                @if (strpos($column, ':'))
                                                                                    {{ strToUpper(substr($item->{strtok($column, ':')}->{str_replace(':', '', strrchr($column, ':'))}, 0, 3)) }}
                                                                                @else
                                                                                    {{ strToUpper(substr($item->$column, 0, 3)) }}
                                                                                @endif
                                                                            </div>
                                                                        </div>
                                                                    @endif
                                                                @endif

                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                        {{ $item->$column }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    @endif
                                                @else
                                                    <td> The attribute does not exists.</td>
                                                @endisset
                                            @endif

                                        @endforeach

                                        @if(!in_array('none', $actionLinks))
                                        <td class="text-right">

                                            @if(in_array('checkout', $actionLinks))
                                                @if(array_key_exists('findColumns', $checkoutRouteParameters))
                                                    @foreach($checkoutParameters() as $parameter)
                                                        @php
                                                            $checkoutLinkParameters[$loop->index] = $item->$parameter;
                                                        @endphp
                                                    @endforeach

                                                    <a href="{{ route($checkoutRouteName(), array_merge($checkoutLinkParameters, [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-shopping-cart"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route($checkoutRouteName(), array_merge($checkoutParameters(), [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-shopping-cart"></i>
                                                    </a>
                                                @endif
                                            @endif

                                            @if(in_array('show', $actionLinks))
                                                @if(array_key_exists('findColumns', $showRouteParameters))
                                                    @foreach($showParameters() as $parameter)
                                                        @php
                                                            $showLinkParameters[$loop->index] = $item->$parameter;
                                                        @endphp
                                                    @endforeach

                                                    <a href="{{ route($showRouteName(), array_merge($showLinkParameters, [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route($showRouteName(), array_merge($showParameters(), [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                @endif
                                            @endif

                                            @if(in_array('edit', $actionLinks))

                                                @if(array_key_exists('findColumns', $editRouteParameters))
                                                    @foreach($editParameters() as $parameter)
                                                        @php
                                                            $editLinkParameters[$loop->index] = $item->$parameter;
                                                        @endphp
                                                    @endforeach

                                                    <a href="{{ route($editRouteName(), array_merge($editLinkParameters, [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-edit"></i>
                                                    </a>
                                                @else
                                                    <a href="{{ route($editRouteName(), array_merge($editParameters(), [$item->id])) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-edit"></i>
                                                    </a>
                                                @endif
                                            @endif

                                            @if(in_array('destroy', $actionLinks))
                                                @if(array_key_exists('findColumns', $destroyRouteParameters))
                                                    @foreach($destroyParameters() as $parameter)
                                                        @php
                                                            $destroyLinkParameters[$loop->index] = $item->$parameter;
                                                        @endphp
                                                    @endforeach
                                                    <form class="d-inline" action="{{ route($destroyRouteName(), array_merge($destroyLinkParameters, [$item->id])) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @else
                                                    <form class="d-inline" action="{{ route($destroyRouteName(), array_merge($destroyParameters(), [$item->id])) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            @endif

                                        </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    @endif

                    @if(method_exists($items, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $items->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
