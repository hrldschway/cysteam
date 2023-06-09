<div>
    <div class="card card-custom gutter-b row">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Journal Entry
                </h3>
            </div>
        </div>
        <div class="card-body pt-5">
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
                    @error('payment.date')
                        <span class="text-red-500">
                            <strong>{{ $message }}</strong>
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
            <table id="itemTable" class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th></th>
                        <th>No.</th>
                        <th>Account</th>
                        <th>Debits</th>
                        <th>Credits</th>
                        <th>Description</th>
                        <th>Partner Type</th>
                        <th>Partner</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="item-row">
                        <td class="align-middle">
                            <button wire:click="add({{ $index }})"
                                class="btn btn-icon btn-light btn-hover-primary remove-row btn-sm mx-1" title="Remove row">
                                <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                            </button>
                        </td>
                        <td class="align-middle">1</td>
                        <td>
                            <div wire:ignore>
                                <select wire:model="account.0" class="form-control coa-select coa-select-{{ $index }}">
                                </select>
                                @error('account.0') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-col">
                                <input wire:model="debit.0" type="number"  class="form-control">
                                @error('debit.0') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-col">
                                <input wire:model="credit.0" type="number"  class="form-control">
                                @error('credit.0') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        </td>
                        <td>
                            <div class="d-flex flex-col">
                                <input wire:model="description.0" type="text"  class="form-control">
                                @error('description.0') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        </td>
                        <td>
                            <div wire:ignore>
                                <select wire:model="partnerType.0" class="form-control searchable-select partner-type-select partner-type-select-{{ $index }}">
                                    <option value=""></option>
                                    <option value="{{ App\Models\Customer::class }}">Customer</option>
                                    <option value="{{ App\Models\Supplier::class }}">Supplier</option>
                                    <option value="{{ App\Models\Employee::class }}">Employee</option>
                                </select>
                                @error('partnerType.0') <span class="text-red-500">{{ $message }}</span>@enderror
                            </div>
                        </td>
                        @if($partnerType)
                            <td>
                                <div wire:ignore>
                                    <select wire:model="partnerId.0" class="form-control partner-select partner-select-{{ $index }}"  wire:key="partner-select-{{ $index }}">
                                    </select>
                                    @error('partnerId.0') <span class="text-red-500">{{ $message }}</span>@enderror
                                </div>
                            </td>
                        @endif
                        <td class="align-middle text-right">
                        </td>
                    </tr>


                    @foreach($inputs as $key => $value)
                        <tr class="item-row">
                            <td class="align-middle">
                            </td>
                            <td class="align-middle">{{ $value }}</td>
                            <td>
                                <div wire:ignore>
                                    <select wire:model="account.{{ $value }}" class="form-control coa-select coa-select-{{ $value }}" wire:key="coa-select-{{ $value }}" >
                                    </select>
                                </div>
                            </td>
                            <td><input wire:model="debit.{{ $value }}" type="number" class="form-control"></td>
                            <td><input wire:model="credit.{{ $value }}" type="number" class="form-control"></td>
                            <td><input wire:model="description.{{ $value }}" type="text" class="form-control"></td>
                            <td>
                                <div wire:ignore>
                                    <select wire:model="partnerType.{{ $value }}" class="form-control searchable-select partner-type-select-{{ $value }}" wire:key="partner-type-select-{{ $value }}">
                                        <option value=""></option>
                                        <option value="{{ App\Models\Customer::class }}">Customer</option>
                                        <option value="{{ App\Models\Supplier::class }}">Supplier</option>
                                        <option value="{{ App\Models\Employee::class }}">Employee</option>
                                    </select>
                                </div>
                            </td>
                            {{-- @if($partnerType.$value) --}}
                                <td>
                                    <div wire:ignore>
                                        <select wire:model="partnerId.{{ $value }}" class="form-control partner-select partner-select-{{ $value }}" wire:key="partner-select-{{ $value }}" style="display: none;">
                                        </select>
                                    </div>
                                </td>
                            {{-- @endif --}}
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
            <div class="col-md-12 d-flex justify-content-end p-0">
                <div class="col-md-12 d-flex flex-col align-items-end p-0">
                    <div class="mb-4 col-md-6 p-0">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Memo</label>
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

<script>
	 
	
    $(document).ready(function() {
        renderJournalDatePicker();
        renderChartOfAccountsSelect({{ $index }});
		$('.partner-type-select-'+{{ $index }}).select2({
			placeholder: 'Select a partner.'
		});

		$('.partner-type-select-'+{{ $index }}).on('change', function(e) {
            // @this.set('partnerType', e.target.value);
			console.log("partner type selected", e.target.value)
			@this.set('partnerType', e.target.value);
            renderPartnersSelect({{ $index }});
        });

		window.livewire.on('newFieldAdded', (index) => {
			// Use the index to find the new field
			renderChartOfAccountsSelect(index);
			$('.partner-type-select-'+index).select2({
				placeholder: 'Select a partner.'
			});
		});

        window.addEventListener('render-partner-select', function () {
            renderPartnersSelect({{ $index }});
        });
    });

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

    function renderChartOfAccountsSelect(index)
    {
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

        $('.coa-select').on('change', function(e) {
            @this.set('account', e.target.value);
        });
    }

    function renderPartnersSelect(index)
    {
        $('.partner-select-'+index).show();
		console.log('im here', index)
        $('.partner-select-'+index).select2({
            placeholder: 'Select a partner.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: @this.url,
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
            @this.set('partnerId', e.target.value);
        });

		
    }
</script>