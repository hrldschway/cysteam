<div class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="row">
        <div class="col-md-12">
            @if($items->count())
                <!--begin: Datatable-->
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            @foreach($columnNames() as $columnName)
                                <th>{{ str_replace('_', ' ', $columnName) }}</th>   
                            @endforeach
                            <th></th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                @foreach($columnNames() as $columnName)
                                    <td>
                                        <div class="d-flex align-items-center">
                                            
                                            @if($loop->first)
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr((isset($item->$columnName->name) ? $item->$columnName->name : $item->$columnName), 0, 3)) }}</div>
                                                </div>
                                            @endif

                                            <div class="ml-3">
                                                <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                                    {{ (isset($item->$columnName->name) ? $item->$columnName->name : $item->$columnName) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                @endforeach

                                <td class="text-right">
                                    <a href="{{ route(strtolower(Str::plural(class_basename($item))) . '.show', $item->id) }}"
                                        class="btn btn-sm btn-clean btn-icon">
                                        <i class="la la-eye"></i>
                                    </a>
                                    <a href="{{ route(strtolower(Str::plural(class_basename($item))) . '.edit', $item->id) }}"
                                        class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                        <i class="la la-edit"></i>
                                    </a>

                                    <form class="d-inline" action="{{ route(strtolower(Str::plural(class_basename($item))) . '.destroy', $item->id) }}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </form>
                                </td>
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