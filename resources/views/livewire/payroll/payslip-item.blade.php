<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Schedules and DTR
                </h3>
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
                                    <th>Overtime</th>
                                    <th>Holiday</th>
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
                                        </td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                Feb 2, 2022
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                Opening Shift
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                8:00am
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                5:00pm
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                8:02am
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                5:00pm
                                            </span>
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
                                                        <a href="{{ route('payrolls.show', $payroll->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View Details</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <a href="{{ route('payrolls.edit', $payroll->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>

                                                    <li class="navi-item">
                                                        <form action="{{ route('payrolls.destroy', $payroll->id) }}"
                                                          method="post">
                                                            @csrf
                                                            @method('DELETE')
                                                            <a class="btn-delete-payroll navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
                                                            </a>
                                                        </form>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </td> --}}
                                </tr>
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
