<div>
    <form wire:submit.prevent="attachHoliday">
        <div class="flex justify-center text-center py-5 overflow-y-auto">
            <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white mb-5">
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Holiday Rate
                        </label>
    
                        <div wire:ignore class="d-flex">
                            <select wire:model="selectedHoliday" id="holiday_id"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                            <a href="{{ route('employeeShiftHolidays.index') }}" class="btn-sm btn-light ml-2" target="_blank" data-toggle="tooltip" data-placement="top" title="Redirect to Holiday Rate Overview">
                                <i class="icon-xl la la-link"></i>
                            </a>
                        </div>
        
                        @error('selectedHoliday') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Date</label>
                        <input wire:model="selectedDate" type="date"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                        @error('selectedDate') <span class="text-red-500">{{ $message }}</span> @enderror
                    </div>
                </div>
    
                <div wire:ignore class="bg-white-50 flex justify-end">
                    <span class="flex w-full rounded-md mt-0 w-auto">
                        <button wire:click="closeAttachHolidayModal()" type="button" id="close_attach_holiday_modal"
                            class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Close
                        </button>
                    </span>
    
                    <span class="flex w-full rounded-md ml-3 w-auto">
                        <button type="submit" id="attach_holiday_button"
                            class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                            Attach
                        </button>
                    </span>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderHolidaysSelect();

            $('#holiday_id').on('change', function(e) {
                @this.set('selectedHoliday', e.target.value);
            });
        });

        function renderHolidaysSelect()
        {
            $('#holiday_id').select2({
                placeholder: 'Select holiday.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('payslips.getHolidays') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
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
        }

        window.addEventListener('reset-selected-holiday', event => {
            $('#holiday_id').val(null).trigger('change');
        })
    </script>
@endpush