<div>
    <div class="card card-custom mb-10">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title">
                <h3 class="card-label">
                    Schedules and DTR
                </h3>
            </div>

            @if ($isToApprove)
                <div class="card-toolbar">
                    <a wire:click="approvePaylistItems({{ $payslip->id }})" class="btn btn-primary">
                        <i class="las la-check"></i>APPROVE
                    </a>
                </div>
            @endif
        </div>

        <div>
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isAttachHolidayModal">
                    <x-slot name="title">
                        Attach Holiday
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.attach.holiday')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
            
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isSetStateModal">
                    <x-slot name="title">
                        Set State
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.set.state')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12"> 
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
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
                                    <th class="text-center">Overtime</th>
                                    <th class="text-center">Amount</th>
                                    <th class="text-center">Holiday</th>
                                    <th class="text-center">State</th>
                                    {{-- <th></th> --}}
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
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ Carbon\Carbon::parse($dateTimeRecord->start_at)->format('H:i A') }}
                                                    </span>

                                                    @if ($payslipItem->date_time_records->count() > 1 && $dtrStartCount < $payslipItem->date_time_records->count())
                                                        @php
                                                            $dtrStartCount += 1;
                                                        @endphp
                                                        <br/>
                                                    @endif
                                                @endforeach

                                            </div>
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                @php
                                                    $dtrEndCount = 1;
                                                @endphp

                                                @foreach ($payslipItem->date_time_records as $dateTimeRecord)
                                                    <span class="text-dark-75 line-height-sm d-block">
                                                        {{ Carbon\Carbon::parse($dateTimeRecord->end_at)->format('H:i A') }}
                                                    </span>

                                                    @if ($payslipItem->date_time_records->count() > 1 && $dtrEndCount < $payslipItem->date_time_records->count())
                                                        @php
                                                            $dtrEndCount += 1;
                                                        @endphp
                                                        <br/>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </td>
                                        {{-- DTR --}}

                                        {{-- <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($payslipItem->start_at)
                                                        {{ Carbon\Carbon::createFromFormat('H:i:s', $payslipItem->start_at)->format('h:i A') }}
                                                    @endif
                                                </span>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="text-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($payslipItem->end_at)
                                                        {{ Carbon\Carbon::createFromFormat('H:i:s', $payslipItem->end_at)->format('h:i A') }}
                                                    @endif
                                                </span>
                                            </div>
                                        </td> --}}

                                        <td>
                                            @if ($payslipItem->start_at && $payslipItem->start_at)
                                                <div class="text-center h-auto d-flex justify-content-center">
                                                    <div class="w-20">
                                                        <input wire:model.lazy="hours.{{ $payslipItem->id }}" key="payslip-item-hours-{{ $payslipItem->id }}"
                                                            id="input_component" name="input_component" type="text" class="form-control">

                                                        @error('hours.' . $payslipItem->id)
                                                            <div class="text-danger">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($payslipItem->dtr_total_hours > 8)
                                                <div class="text-center">   
                                                    <input wire:model="overtime.{{ $payslipItem->id }}" key="payslip-item-overtime-{{ $payslipItem->id }}"
                                                        type="checkbox" class="form-checkbox h-6 w-6 text-green-500 mr-3">  
                                                </div>                                                  
                                            @endif
                                        </td>

                                        <td>
                                            <div>
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($payslipItem->amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            @if ($payslipItem->start_at && $payslipItem->start_at)
                                                <div class="text-center">
                                                    @if (!$payslipItem->employeeShiftHoliday)
                                                        <span class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                            Attach Holiday

                                                            <button wire:click="openAttachHolidayModal({{ $payslipItem->id }})" class="ml-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                                </svg>
                                                            </button>
                                                        </span>
                                                    @else
                                                        <span class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                            {{ $payslipItem->employeeShiftHoliday->title }}

                                                            <button wire:click="detachHoliday({{ $payslipItem->id }})" class="ml-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                            </button>
                                                        </span>
                                                    @endif
                                                    {{-- <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($payslipItem->employeeShiftHoliday)
                                                            {{ $payslipItem->employeeShiftHoliday->title }}
                                                        @endif
                                                    </span> --}}
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="text-center">
                                                @if (!$payslipItem->dtr_state)
                                                    <span class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                        Set State

                                                        <button wire:click="openSetStateModal({{ $payslipItem->id }})" class="ml-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                            </svg>
                                                        </button>
                                                    </span>
                                                @else
                                                    <span class="text-dark-75 line-height-sm d-block pb-2 d-flex align-items-center justify-content-end">
                                                        {{ $payslipItem->dtr_state }}

                                                        <button wire:click="detachState({{ $payslipItem->id }})" class="ml-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-danger" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                            </svg>
                                                        </button>
                                                    </span>
                                                @endif
                                            </div>
                                        </td>

                                        {{-- <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a wire:click="openSetStateModal({{ $payslipItem->id }})" class="navi-link cursor-pointer">
                                                                <span class="navi-icon"><i class="las la-pen"></i></span>
                                                                <span class="navi-text">Set State</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="openAttachHolidayModal({{ $payslipItem->id }})" class="navi-link cursor-pointer">
                                                                <span class="navi-icon"><i class="las la-link"></i></span>
                                                                <span class="navi-text">Attach Holiday</span>
                                                            </a>
                                                        </li>

                                                        <li class="navi-item">
                                                            <a wire:click="detachHoliday({{ $payslipItem->id }})" class="navi-link cursor-pointer">
                                                                <span class="navi-icon"><i class="las la-unlink"></i></span>
                                                                <span class="navi-text">Detach Holiday</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td> --}}
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
