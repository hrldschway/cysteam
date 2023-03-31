<div class="col-md-12">
    <div class="card card-custom card-stretch">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items Sales Comparison 
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap">
                        <select wire:model.lazy="overviewDisplay" name="overview-display" id="overview-display"
                            class="form-control searchable-select">
                            <option value="trimestral-item-activities">Current month & last 2 months</option>
                            <option value="weekly-item-activities">Weeks in current month</option>
                        </select>
                    </div>
                </div>
                <div wire:ignore>
                    <div class="input-group d-flex flex-nowrap ml-3">
                        <select wire:model="selectedSupplier" id="supplier-select" style="width: 330px"
                            class="appearance-none border rounded p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-3">
            <div wire:loading class="col-md-12">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            @switch($overviewDisplay)
                @case('trimestral-item-activities')
                    <table wire:loading.remove class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <th class="text-left">
                                Item
                            </th>
                            <th class="text-center">
                                {{ date('F', strtotime($last2Month)) }}
                            </th>
                            <th class="text-center">
                                {{ date('F', strtotime($lastMonth)) }}
                            </th>
                            <th class="text-center">
                                {{ date('F', strtotime($currentMonth)) }}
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
                                    <td class="text-center" style="color: {{ $item['colors']['last2MonthColor'] }}">{{ number_format($item['last2Month'], 2) }}</td>
                                    <td class="text-center" style="color: {{ $item['colors']['lastMonthColor'] }}">{{ number_format($item['lastMonth'], 2) }}</td>
                                    <td class="text-center" style="color: {{ $item['colors']['currentMonthColor'] }}">{{ number_format($item['currentMonth'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @break
                @case('weekly-item-activities')
                    <table wire:loading.remove class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <th>
                                Item
                            </th>
                            <th class="whitespace-no-wrap">
                                1st Week
                            </th>
                            <th class="whitespace-no-wrap">
                                2nd Week
                            </th>
                            <th class="whitespace-no-wrap">
                                3rd Week
                            </th>
                            <th class="whitespace-no-wrap">
                                4th Week
                            </th>
                        </thead>
                        <tbody>
                            @foreach ($consolidatedItems as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('items.show', $item['id']) }}">
                                            {{ $item['name'] }}
                                        </a>
                                    </td>
                                    <td style="color: {{ $item['colors']['firstWeekColor'] }}">{{ number_format($item['firstWeek'], 2) }}</td>
                                    <td style="color: {{ $item['colors']['secondWeekColor'] }}">{{ number_format($item['secondWeek'], 2) }}</td>
                                    <td style="color: {{ $item['colors']['thirdWeekColor'] }}">{{ number_format($item['thirdWeek'], 2) }}</td>
                                    <td style="color: {{ $item['colors']['fourthWeekColor'] }}">{{ number_format($item['fourthWeek'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @break
            @endswitch
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderOverviewDisplaySelect();
            renderSuppliersSelect();
        });

        function renderOverviewDisplaySelect() {
            $('#overview-display').select2({
                placeholder: 'Select overview display',
                width: "100%",
            });

            $('#overview-display').on('change', function(e) {
                @this.set('overviewDisplay', e.target.value);
            });
        }

        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select supplier.',
                width: "100%",
                ajax: {
                    url: "{{ route('salespersons.suppliers') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }

                        return query;
                    },
                    processResults: function (data) {
                        console.log('has more pages: ', data.hasMorePages)
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#supplier-select').on('change', function(e) {
                @this.set('selectedSupplier', e.target.value);
            });
        }
    </script>
@endpush
