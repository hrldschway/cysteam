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
                            <option value="trimestral-item-activities">Trimestral Item Activities</option>
                            <option value="weekly-item-activities">Weekly Item Activities</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Analysis
                                <i class="la la-sync-alt ml-2"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-3">
            @switch($overviewDisplay)
                @case('trimestral-item-activities')
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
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
                                    <td class="text-center">{{ number_format($item['last2Month'], 2) }}</td>
                                    <td class="text-center">{{ number_format($item['lastMonth'], 2) }}</td>
                                    <td class="text-center">{{ number_format($item['currentMonth'], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @break
                @case('weekly-item-activities')
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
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
                            <th class="whitespace-no-wrap">
                                5th Week
                            </th>
                        </thead>
                        <tbody>
                            @foreach ($weeklyItemActivities as $item)
                                <tr>
                                    <td>
                                        <a href="{{ route('items.show', $item['id']) }}">
                                            {{ $item['name'] }}
                                        </a>
                                    </td>
                                    <td>{{ number_format($item['firstWeek'], 2) }}</td>
                                    <td>{{ number_format($item['secondWeek'], 2) }}</td>
                                    <td>{{ number_format($item['thirdWeek'], 2) }}</td>
                                    <td>{{ number_format($item['fourthWeek'], 2) }}</td>
                                    <td>{{ number_format($item['fifthWeek'], 2) }}</td>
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
    </script>
@endpush
