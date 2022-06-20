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
                            <th class="text-center">OT Hours</th>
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

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($payslipItem->start_at)
                                                {{ Carbon\Carbon::parse($payslipItem->start_at)->format('h:i A') }}
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($payslipItem->end_at)
                                                {{ Carbon\Carbon::parse($payslipItem->end_at)->format('h:i A') }}
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            {{ round($payslipItem->hours, 2) }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            <input wire:model.lazy="overtimeHours.{{ $payslipItem->id }}" 
                                                key="payslip-item-overtime-hours-{{ $payslipItem->id }}"
                                                type="text" class="text-center bg-white w-20" disabled>
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @money($payslipItem->amount ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </td>
                                
                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($payslipItem->employeeShiftHoliday)
                                                {{ $payslipItem->employeeShiftHoliday->title }} ({{ $payslipItem->employeeShiftHoliday->rate }})
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            {{ $payslipItem->dtr_state }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>