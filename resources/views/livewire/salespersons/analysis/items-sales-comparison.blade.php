<div class="col-md-12">
    <div class="card card-custom card-stretch">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items Sales Comparison
                </h3>
            </div>
        </div>
        <div class="card-body pt-3">
            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                <thead>
                    <th class="text-left">
                        Item
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($currentMonth)) }}
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($pastMonth1)) }}
                    </th>
                    <th class="text-center">
                        {{ date('F', strtotime($pastMonth2)) }}
                    </th>
                
                </thead>
                <tbody>
                    @foreach ($consolidatedItems as $item)
                        <tr>
                            <td title="{{ $item['name'] }}" data-toggle="tooltip" class="text-truncate text-left" style="max-width: 200px">
                                <a href="{{ route('items.show', $item['id']) }}">
                                    {{ $item['name'] }}
                                </a>
                            </td>
                            <td class="text-center">{{ number_format($item['currentMonth'], 2) }}</td>
                            <td class="text-center">{{ number_format($item['pastMonth'], 2) }}</td>
                            <td class="text-center">{{ number_format($item['past2Month'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            @if(method_exists($consolidatedItems, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $consolidatedItems->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
