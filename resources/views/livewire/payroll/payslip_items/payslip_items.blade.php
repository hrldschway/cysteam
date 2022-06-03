<div class="card-body">
    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
        <div class="row">
            <div class="col-md-12">
                @if ($payslipItems->isNotEmpty())
                    <table
                        class="table table-responsive-md table-separate table-head-custom 
                        table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th></th>
                                <th></th>
                                <th colspan="2" class="text-center">Schedule</th>
                                <th colspan="2" class="text-center">DTR</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Shift</th>
                                <th class="text-center">In</th>
                                <th class="text-center">Out</th>
                                <th class="text-center">In</th>
                                <th class="text-center">Out</th>
                                <th class="text-center">Hours</th>
                                <th class="text-center">OT Hours</th>
                                <th class="text-center">Overtime</th>
                                <th class="text-center">Amount</th>
                                <th class="text-center">Holiday</th>
                                <th class="text-center">State</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($payslipItems as $payslipItem)
                                <tr>
                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::parse($payslipItem->date_at)->format('F j, Y') }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $payslipItem->employeeSchedule->employeeShift->title }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::createFromFormat('H:i:s', $payslipItem->employeeSchedule->employeeShift->time_start)->format('h:i A') }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ Carbon\Carbon::createFromFormat('H:i:s', $payslipItem->employeeSchedule->employeeShift->time_end)->format('h:i A') }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- DTR --}}
                                    <td>
                                        <div class="text-center">
                                            @php
                                                $dtrStartCount = 1;
                                            @endphp

                                            @foreach ($payslipItem->date_time_records as $dateTimeRecord)
                                                <span
                                                    class="text-dark-75 line-height-sm d-block @if ($payslipItem->date_time_records->count() == 1) pb-2 @else pb-1 @endif">
                                                    {{ Carbon\Carbon::parse($dateTimeRecord->start_at)->format('h:i A') }}
                                                </span>

                                                @if ($payslipItem->date_time_records->count() > 1 && $dtrStartCount < $payslipItem->date_time_records->count())
                                                    @php
                                                        $dtrStartCount += 1;
                                                    @endphp
                                                    <br />
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-right">
                                            @php
                                                $dtrEndCount = 1;
                                            @endphp

                                            @foreach ($payslipItem->date_time_records as $dateTimeRecord)
                                                <span
                                                    class="text-dark-75 line-height-sm d-block @if ($payslipItem->date_time_records->count() == 1) pb-2 @endif @if (!$loop->first) pb-1 @endif">
                                                    {{ Carbon\Carbon::parse($dateTimeRecord->end_at)->format('h:i A') }}
                                                    <button data-toggle="tooltip" title="Remove DTR"
                                                        wire:click="confirmRemoveDTR({{ $payslipItem->id }}, {{ $dateTimeRecord->id }})"
                                                        class="ml-2">
                                                        <i class="la la-trash text-danger"  data-toggle="tooltip" title="Remove DTR"></i>
                                                    </button>
                                                </span>

                                                @if ($payslipItem->date_time_records->count() > 1 && $dtrEndCount < $payslipItem->date_time_records->count())
                                                    @php
                                                        $dtrEndCount += 1;
                                                    @endphp
                                                    <br />
                                                @endif
                                            @endforeach
                                        </div>
                                    </td>
                                    {{-- DTR --}}

                                    <td>
                                        @if ($payslipItem->start_at && $payslipItem->start_at)
                                            <div class="text-center h-auto d-flex justify-content-center">
                                                <div class="w-20">
                                                    <input wire:model.lazy="hours.{{ $payslipItem->id }}"
                                                        key="payslip-item-hours-{{ $payslipItem->id }}"
                                                        id="input_component" name="input_component" type="text"
                                                        class="form-control" autocomplete="false">

                                                    @error('hours.' . $payslipItem->id)
                                                        <div class="text-danger">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                <input wire:model.lazy="overtimeHours.{{ $payslipItem->id }}"
                                                    key="payslip-item-overtime-hours-{{ $payslipItem->id }}"
                                                    type="text" class="text-center bg-white w-20" disabled>
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        @if ($payslipItem->dtr_total_hours)
                                            <div class="text-center">
                                                @if (!$payslipItem->overtime)
                                                    <span
                                                        class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                        Attach OT

                                                        <button
                                                            wire:click="openAttachOvertimeModal({{ $payslipItem->id }})"
                                                            class="ml-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-6 w-6 text-success" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="1"
                                                                    d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                            </svg>
                                                        </button>
                                                    </span>
                                                @else
                                                    <span
                                                        class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                        {{ $payslipItem->overtime->title }}

                                                        <button wire:click="detachOvertime({{ $payslipItem->id }})"
                                                            class="ml-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="h-6 w-6 text-danger" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </button>
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-75 line-height-sm d-block mr-2">
                                                @money($payslipItem->amount ?? 0, 'PHP')
                                            </span>

                                            @if ($payslipItem->end_at > $payslipItem->night_start)
                                                @if ($payslipItem->is_night_differential)
                                                    <input
                                                        key="payslip-item-{{ $payslipItem->id }}-is-night-differential"
                                                        wire:click="updateNightDifferential({{ $payslipItem->id }}, false)"
                                                        checked="true" data-toggle="tooltip"
                                                        data-title="Remove Night Differential"
                                                        value="{{ $payslipItem->id }}" type="checkbox"
                                                        class="form-checkbox h-6 w-6 text-green-500 mr-3">
                                                @else
                                                    <input
                                                        key="payslip-item-{{ $payslipItem->id }}-is-night-differential"
                                                        wire:click="updateNightDifferential('{{ $payslipItem->id }}', true)"
                                                        data-toggle="tooltip" data-title="Apply Night Differential"
                                                        value="{{ $payslipItem->id }}" type="checkbox"
                                                        class="form-checkbox h-6 w-6 text-green-500 mr-3">
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        @if ($payslipItem->start_at && $payslipItem->end_at)
                                            <div class="text-center">
                                                @if ($payslipItem->employeeShiftHoliday)
                                                    <span
                                                        class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                        {{ $payslipItem->employeeShiftHoliday->title }} ({{ $payslipItem->employeeShiftHoliday->rate }})
                                                    </span>
                                                @endif
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            @if (!$payslipItem->dtr_state)
                                                <span
                                                    class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                    Set State

                                                    <button wire:click="openSetStateModal({{ $payslipItem->id }})"
                                                        class="ml-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="1"
                                                                d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                        </svg>
                                                    </button>
                                                </span>
                                            @else
                                                <span
                                                    class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                    {{ $payslipItem->dtr_state }}

                                                    <button wire:click="detachState({{ $payslipItem->id }})"
                                                        class="ml-2">
                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                            class="h-6 w-6 text-danger" fill="none" viewBox="0 0 24 24"
                                                            stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                        </svg>
                                                    </button>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $payslipItems->links() }}
                    </div>
                @else
                    <div class="col-md-12 py-10">
                        <div class="d-flex flex-column align-items-center">
                            <img class="h-40 w-40" src="{{ asset('images/svg/calendar.svg') }}" />
                            <div class="mt-5 text-center d-flex flex-column">
                                <h4>There is no SCHEDULE or DTR attached.</h4>
                                <h4>Add a new <button wire:click="openCreateModal">schedule</button>.</h4>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
