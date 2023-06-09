<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h3 class="card-label">
                    Journal Entry
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="w-100 d-flex justify-content-between align-items-center">
                {{-- Date --}}
                <div class="d-flex flex-col">
                    <label for="journal-date" class="font-weight-bold">
                        Journal Date:
                    </label>
                    <div wire:ignore class="input-group date">
                        <input id="journal-date" type="text" class="form-control datepicker field"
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
                {{-- Date --}}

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
                                    <th class="whitespace-no-wrap">Partner Type</th>
                                    <th class="whitespace-no-wrap">Partner</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($inputs as $key => $value)
                                    <tr class="item-row">
                                        <td class="align-middle">{{ $value }}</td>
                                        <td>
                                            <div wire:ignore>
                                                <select wire:model="account.{{ $value }}" class="form-control coa-select coa-select-{{ $value }}" wire:key="coa-select-{{ $value }}" >
                                                </select>
                                            </div>
                                            @error('account.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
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
                                            @error('credit.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td>
                                            <div wire:ignore>
                                                <select wire:model="partnerType.{{ $value }}" class="form-control searchable-select partner-type-select partner-type-select-{{ $value }}" data-index="{{ $value }}" wire:key="partner-type-select-{{ $value }}">
                                                    <option value=""></option>
                                                    <option value="customers">Customer</option>
                                                    <option value="suppliers">Supplier</option>
                                                    <option value="employees">Employee</option>
                                                </select>
                                            </div>
                                            @error('partnerType.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td>
                                            <div wire:ignore>
                                                <select wire:model="partnerId.{{ $value }}" class="form-control partner-select partner-select-{{ $value }}" wire:key="partner-select-{{ $value }}" style="display: none;">
                                                </select>
                                            </div>
                                            @error('partnerId.' . $value) <span class="text-red-500">{{ $message }}</span>@enderror
                                        </td>
                                        <td class="align-middle text-right">
                                            {{-- <button type="button" class="btn btn-danger remove-row btn-sm">Remove</button> --}}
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
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-12 d-flex justify-content-between p-0 mt-5">
                        <div class="col-md-6 p-0 text-left">
                            <button wire:click="add({{ $index }})" class="btn btn-sm btn-light">
                                <i class="la la-plus icon-nm"></i>
                                Add Row
                            </button>
                        </div>
                        <div class="col-md-6 p-0">
                            <div class="col-md-12 d-flex flex-col align-items-end p-0">
                                <div class="mb-4 col-md-12 p-0">
                                    <label for="exampleFormControlInput1"
                                        class="block text-left text-gray-700 text-sm font-bold mb-2">Memo</label>
                                    <textarea wire:model="memo" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                        id="exampleFormControlInput1" placeholder="Enter memo"></textarea>
                                    @error('memo') <span class="text-red-500">{{ $message }}</span>@enderror
                                </div>
                                <div class="text-right">
                                    <button wire:click.prevent="create" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="create">
                                        <div class="d-flex align-items-center">
                                            <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                            <span wire:loading wire:target="create">Creating...</span>
                                        </div>
                                        <span wire:loading.remove wire:target="create">Create</span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title d-flex justify-content-between">
                <h3 class="card-label">
                    Manual Journals
                </h3>
            </div>
        </div>

        <div class="card-body pt-5">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="w-100 d-flex align-items-center">
                        <div class="form-group mb-0" style="width: 100%">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div wire:loading class="col-md-12 mt-8">
                        <div class="w-100 d-flex justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl">Loading...</span>
                        </div>
                    </div>
                    <div wire:loading.remove class="col-md-12">
                        @if ($manualJournals->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th>Memo</th>
                                    <th>Is Adjusting Journal Entry</th>
                                    <th>Price</th>
                                    <th></th>
                                </thead>
                                <tbody>
                                    @foreach ($manualJournals as $manualJournal)
                                        <tr>
                                            <td>
                                                {{ $manualJournal->memo }}
                                            </td>
                                            <td>
                                                @if($manualJournal->is_adjusting_journal_entry)
                                                    <i class="la la-check text-success"></i>
                                                @else
                                                    <i class="la la-close text-danger"></i>
                                                @endif
                                            </td>
                                            <td>
                                                {{ date('F j, Y', strtotime($manualJournal->journal_date)) }}
                                            </td>
                                            <td>
                                                <div class="d-flex justify-content-end align-items-center">
                                                    <a href="{{ route('manualJournals.index') }}"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update customer category" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="w-100 d-flex justify-content-center">
                                <div class="d-flex flex-col align-items-center">
                                    <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                            <rect x="0" y="0" width="24" height="24"/>
                                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                        </g>
                                    </svg><!--end::Svg Icon--></span>
                                    @if ($search)
                                        <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                    @else
                                        <span class="text-lg text-dark mt-5">There are currently no items.</span>
                                    @endif
                                </div>
                            </div>
                        @endif
                        @if(method_exists($manualJournals, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $manualJournals->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        initializeSelect2(1);
        window.livewire.on('newFieldAdded', (index) => {
            initializeSelect2(index);
        });
    });

    function initializeSelect2(index) {
        renderJournalDatePicker();
        renderChartOfAccountsSelect(index);
        initializePartnerTypeSelect(index);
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

    function renderChartOfAccountsSelect(index) {
        $('.coa-select-'+index).select2({
            placeholder: 'Select an account.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('manualJournals.chartOfAccounts') }}",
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

    function initializePartnerTypeSelect(index) {
        $('.partner-type-select-'+index).select2({
            placeholder: 'Select a partner.'
        }).on('select2:select', function (e) {
            var selectedValue = $(e.currentTarget).val();
            @this.set('partnerType.' + index, selectedValue);
            renderPartnersSelect(index, selectedValue);
        });
    }

    function renderPartnersSelect(index, partnerType) {
        $('.partner-select-'+index).show();
        $('.partner-select-'+index).select2({
            placeholder: 'Select a partner.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: '/manual-journals/'+partnerType,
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
            @this.set('partnerId.' + index, e.target.value);
        });
    }
</script>
