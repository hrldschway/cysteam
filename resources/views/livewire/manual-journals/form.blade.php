<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Journal Entries 
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="w-100 d-flex justify-content-between align-items-center">
                <div class="d-flex flex-col">
                    <label for="journal-date" class="font-weight-bold">
                        Journal Date:
                    </label>
                    <div wire:ignore class="input-group date">
                        <input wire:model="journalDate" id="journal-date" type="text" class="form-control datepicker field"
                            name="date" readonly placeholder="Select date" />
                        <div class="input-group-append">
                            <span class="input-group-text">
                                <i class="la la-calendar-check-o"></i>
                            </span>
                        </div>
                    </div>
                    @error('journalDate') 
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                <div class="d-flex flex-col align-items-end">
                    <label for="journal-date" class="font-weight-bold">
                        Is Adjusting Journal Entry?
                    </label>
                    <span class="switch switch-success switch-sm">
                        <label>
                            <input wire:model="isAdjustingJournalEntry" type="checkbox" checked="checked" name="select"/>
                            <span></span>
                        </label>
                    </span>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 overflow-x-auto">
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="whitespace-no-wrap">No.</th>
                                    <th class="whitespace-no-wrap">Account</th>
                                    <th class="whitespace-no-wrap">Debits</th>
                                    <th class="whitespace-no-wrap">Credits</th>
                                    <th class="whitespace-no-wrap">Description</th>
                                    <th class="whitespace-no-wrap">Partner</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($inputs as $key => $value)
                                    <tr class="item-row">
                                        <td class="align-middle">{{ $value }}</td>
                                        <td>
                                            @if($manualJournal->id)
                                                <input readonly value="{{ $accountName[$value] }}" class="form-control"
                                                    data-title="{{ $accountName[$value] }}" data-toggle="tooltip">
                                            @else
                                                <div wire:ignore>
                                                    <select wire:model="account.{{ $value }}" class="form-control coa-select coa-select-{{ $value }}" wire:key="coa-select-{{ $value }}" >
                                                    </select>
                                                </div>
                                                @error('account.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                            @endif
                                        </td>
                                        <td>
                                            <input wire:model="debit.{{ $value }}" type="number" class="form-control">
                                            @error('debit.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td>
                                            <input wire:model="credit.{{ $value }}" type="number" class="form-control">
                                            @error('credit.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td>
                                            <input wire:model="description.{{ $value }}" type="text" class="form-control">
                                            @error('description.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td>
                                            @if ($manualJournal->id)
                                                <input readonly value="{{ $partnerName[$value] }}" class="form-control" 
                                                    data-title="{{ $partnerName[$value] }}" data-toggle="tooltip">
                                            @else
                                                <input wire:model="partnerType.{{ $value }}" hidden>
                                                <div wire:ignore>
                                                    <select wire:model="partnerId.{{ $value }}" class="form-control partner-select partner-select-{{ $value }}" wire:key="partner-select-{{ $value }}">
                                                    </select>
                                                </div>
                                                @error('partnerId.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                            @endif
                                        </td>
                                        <td class="align-middle text-right">
                                            @if(!$manualJournal->id)
                                                <button wire:click="remove({{ $value }})"
                                                    class="btn btn-icon btn-light btn-hover-danger remove-row btn-sm mx-1" title="Remove row">
                                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if(!$manualJournal->id)
                        <div class="w-100 d-flex pl-4">
                            <button wire:click="add({{ $index }})" class="btn btn-sm btn-light">
                                <i class="la la-plus icon-nm"></i>
                                Add Row
                            </button>
                        </div>
                    @endif
                    <div class="w-100 mt-5 col-md-12 d-flex flex-col">
                        <div wire:click="toggleRecurringForm" class="d-flex align-items-center cursor-pointer" wire:target="toggleRecurringForm">
                            <h6 class="text-dark mr-3 mb-1">Recurring Settings</h6>
                            <span wire:loading wire:target="toggleRecurringForm" class="spinner spinner-track spinner-sm mr-8" role="status" aria-hidden="true"></span>
                            <div wire:loading.remove wire:target="toggleRecurringForm">
                                @if($displayRecurringForm)
                                    <i class="ki ki-arrow-down text-dark-75 icon-nm"></i>
                                @else
                                    <i class="ki ki-arrow-next text-dark-75 icon-nm"></i>
                                @endif
                            </div>
                        </div>
                        @if($displayRecurringForm)
                            <div class="d-flex flex-col  border border-1 border-dark-50 rounded-md p-5 my-5">
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important;">
                                    <thead>
                                        <tr>
                                            <th class="whitespace-no-wrap">Template Name</th>
                                            <th class="whitespace-no-wrap">Type</th>
                                            <th class="whitespace-no-wrap">Days in advance</th>
                                            <th></th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <tr class="item-row">
                                            <td class="align-top">
                                                <input wire:model="template_name" type="text" class="form-control">
                                                @error('template_name') <span class="text-red-500">{{ $message }}</span>@enderror
                                            </td>
                                            <td class="align-top">
                                                <div wire:ignore>
                                                    <select wire:model="type" id="type-select" class="form-control searchable-select">
                                                        <option value=""></option>
                                                        @foreach ($recurringTypes as $recurringType)
                                                            <option value="{{ $recurringType }}">{{ $recurringType }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @error('type') <span class="text-red-500">{{ $message }}</span>@enderror
                                            </td>
                                            <td class="align-top">
                                                <input wire:model="days_in_advance" type="number" class="form-control">
                                                @error('days_in_advance') <span class="text-red-500">{{ $message }}</span>@enderror
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                                @if($type == App\Enums\RecurringTypeEnum::SCHEDULED)
                                    <div class="p-0 col-md-12 overflow-x-auto">
                                        <table
                                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important;">
                                            <thead>
                                                <tr>
                                                    <th class="whitespace-no-wrap">Interval</th>
                                                    <th class="whitespace-no-wrap">Recurring Type</th>
                                                    <th class="whitespace-no-wrap">Recurring Day</th>
                                                    <th class="whitespace-no-wrap">Recurring Month</th>
                                                    <th class="whitespace-no-wrap">Start Date</th>
                                                    <th class="whitespace-no-wrap">End Date</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <tr class="item-row">
                                                    <td class="align-top">
                                                        <div wire:ignore>
                                                            <select wire:model="interval" id="interval-select" class="form-control searchable-select">
                                                                <option value=""></option>
                                                                <option value="Monthly">Monthly</option>
                                                            </select>
                                                        </div>
                                                        @error('interval') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                    <td class="align-top">
                                                        <div wire:ignore>
                                                            <select wire:model="recurring_type" id="recurring-type-select" class="form-control searchable-select">
                                                                <option value=""></option>
                                                                <option value="Day">Day</option>
                                                                <option value="Week">Week</option>
                                                            </select>
                                                        </div>
                                                        @error('recurring_type') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                    <td class="align-top">
                                                        <div wire:ignore>
                                                            <select wire:model="recurring_day" id="recurring-day-select" class="form-control searchable-select">
                                                                <option value=""></option>
                                                                @foreach ($recurringDays as $recurringDay)
                                                                    <option value="{{ $recurringDay }}">{{ $recurringDay }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        @error('recurring_day') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                    <td class="align-top">
                                                        <input wire:model="recurring_month" type="number" class="form-control">
                                                        @error('recurring_month') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                    <td class="align-top">
                                                        <div wire:ignore class="input-group date">
                                                            <input wire:model="start_date" id="start-date" type="text" class="form-control datepicker field"
                                                                name="date" readonly placeholder="Select date" />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">
                                                                    <i class="la la-calendar-check-o"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @error('start_date') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                    <td class="align-top">
                                                        <div wire:ignore class="input-group date">
                                                            <input wire:model="end_date" id="end-date" type="text" class="form-control datepicker field"
                                                                name="date" readonly placeholder="Select date" />
                                                            <div class="input-group-append">
                                                                <span class="input-group-text">
                                                                    <i class="la la-calendar-check-o"></i>
                                                                </span>
                                                            </div>
                                                        </div>
                                                        @error('end_date') <span class="text-red-500">{{ $message }}</span>@enderror
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                    <div class="col-md-12 gutter-b">
                        <div class="w-100 mt-3 p-5 border border-1 border-dark-50 rounded">
                            <div class="w-100 d-flex justify-content-between align-items-center">
                                <span class="text-lg text-dark-75 font-weight-bolder">Files</span>
                                <div class="d-flex flex-col">
                                    @if (config('company.uploadcare_public_key'))
                                        <div wire:ignore>
                                            <input type="hidden" role="uploadcare-uploader" data-public-key="{{ config('company.uploadcare_public_key') }}"
                                                data-tabs="file camera url facebook gdrive gphotos" data-btn-text="Upload File" />
                                        </div>
                                    @else
                                        <span class="label label-primary label-inline font-weight-lighter my-2">
                                            Uploading is disabled. Please configure upload care.
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($files != [])
                                <table
                                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important;">
                                    <thead>
                                        <th>Name</th>
                                        <th></th>
                                    </thead>
                                    <tbody>
                                        @foreach ($files as $key => $file)
                                            <tr>
                                                <td>
                                                    <a href="{{ $file['url'] }}" target="_blank">
                                                        {{ $file['name'] }}
                                                    </a>
                                                </td>
                                                <td class="text-right">
                                                    <button wire:click="removeFile({{ $key }})"
                                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Remove file">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table> 
                            @endif
                        </div>
                    </div>
                    <div class="w-100 d-flex justify-content-end">
                        <div class="col-md-12 d-flex flex-col align-items-end">
                            <div class="col-md-6 mb-4 p-0">
                                <label for="exampleFormControlInput1"
                                    class="block text-left text-gray-700 text-sm font-bold mb-2">Memo</label>
                                <textarea wire:model="memo" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                    id="exampleFormControlInput1" placeholder="Enter memo"></textarea>
                                @error('memo') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                            @if(!$manualJournal->is_locked)
                                <div class="text-right">
                                    <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                                        <div class="d-flex align-items-center">
                                            <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                            <span wire:loading wire:target="save">Saving...</span>
                                        </div>
                                        <span wire:loading.remove wire:target="save">Save</span>
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var index = @this.index;
        renderPartnersSelect();
        initializeSelect2(1);
        window.livewire.on('newFieldAdded', (index) => {
            initializeSelect2(index);
        });
        window.addEventListener('render-type-select', function() {
            renderTypeSelect();
        });
        window.addEventListener('render-recurring-type-select', function() {
            renderIntervalSelect();
            renderRecurringTypeSelect();
            renderRecurringDaySelect();
            renderStartDatePicker();
            renderEndDatePicker();
        });
    });

    function initializeSelect2(index) {
        renderJournalDatePicker();
        renderChartOfAccountsSelect(index);
        renderPartnersSelect(index);
    }

    function renderJournalDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        });

        $('#journal-date').on('change', function(e) {
            @this.set('journalDate', e.target.value);
        });
    }

    function renderStartDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows,
                width: "150px"
            });
        });

        $('#start-date').on('change', function(e) {
            @this.set('start_date', e.target.value);
        });
    }

    function renderEndDatePicker() {
        var arrows;
        arrows = {
            leftArrow: '<i class="la la-angle-left"></i>',
            rightArrow: '<i class="la la-angle-right"></i>'
        }
        $(function() {
            $('.datepicker').datepicker({
                todayHighlight: true,
                orientation: "top left",
                templates: arrows,
                width: "150px"
            });
        });

        $('#end-date').on('change', function(e) {
            @this.set('end_date', e.target.value);
        });
    }

    function renderChartOfAccountsSelect(index) {
        $('.coa-select-'+index).select2({
            placeholder: 'Select an account.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('chartOfAccounts.childlessChartOfAccounts') }}",
                data: function (params) {
                    var query = {
                        source_type: @this.employeeCommission.source_type,
                        search: params.term,
                        page: params.page || 1,
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('.coa-select-'+index).on('change', function(e) {
            @this.set('account.' + index, e.target.value);
        });
    }

    function renderPartnersSelect(index) {
        $('.partner-select-'+index).select2({
            placeholder: 'Select a partner.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('manualJournals.partners') }}",
                data: function (params) {
                    var query = {
                        source_type: @this.employeeCommission.source_type,
                        search: params.term,
                        page: params.page || 1,
                    }
                    return query;
                },
                processResults: function (data) {
                    return {
                        results: data.results,
                        pagination: {
                            more: data.hasMorePages,
                        },
                    };
                }
            },
        });

        $('.partner-select-'+index).on('change', function(e) {
            var data = e.target.value;
            var partnerId = data.split(' ')[0];
            var partnerType = data.split(' ')[1];
            @this.set('partnerType.' + index, partnerType);
            @this.set('partnerId.' + index, partnerId);
        });
    }

    function renderTypeSelect() {
        $('#type-select').select2({
            placeholder: 'Select type.',
            width: "100%",
            allowClear: true,
        });

        $('#type-select').on('change', function(e) {
            @this.set('type', e.target.value);
        });
    }

    function renderIntervalSelect() {
        $('#interval-select').select2({
            placeholder: 'Select value.',
            width: "130px",
            allowClear: true,
        });

        $('#interval-select').on('change', function(e) {
            @this.set('interval', e.target.value);
        });
    }

    function renderRecurringTypeSelect() {
        $('#recurring-type-select').select2({
            placeholder: 'Select value.',
            width: "130px",
            allowClear: true,
        });

        $('#recurring-type-select').on('change', function(e) {
            @this.set('recurring_type', e.target.value);
        });
    }

    function renderRecurringDaySelect() {
        $('#recurring-day-select').select2({
            placeholder: 'Select value.',
            width: "130px",
            allowClear: true,
        });

        $('#recurring-day-select').on('change', function(e) {
            @this.set('recurring_day', e.target.value);
        });
    }
</script>

<script src="https://ucarecdn.com/libs/widget/3.x/uploadcare.lang.en.min.js"></script>
<script>
    uploadcare.initialize().forEach(widget => {
        widget.inputElement.nextSibling.querySelector(".uploadcare--widget__button_type_open").innerHTML =
            widget.inputElement.getAttribute("data-btn-text");

        widget.onUploadComplete(fileInfo => {
            @this.uploadFileInfo(fileInfo);
            widget.value(null);
        });
    });
</script>
