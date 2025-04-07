<div class="w-100">
    <div class="w-100 d-flex justify-content-between align-items-center mb-8">
        <h2 class="text-dark-75 mb-0">Employee Commissions</h2>
        <div class="d-flex align-items-center">
            <div class="input-group mr-5">
                <input wire:model="search" type="search" class="form-control bg-transparent" placeholder="Search for..." />
                <div class="input-group-append">
                    <button class="btn btn-secondary" type="submit">Search</button>
                </div>
            </div>
            <div wire:ignore>
                <div class="input-group d-flex flex-nowrap" style="width: 200px">
                    <select wire:model.lazy="selectedSource" id="filter-by-source"
                        class="form-control searchable-select bg-transparent">
                        <option value="All">All</option>
                        <option value="{{ App\Models\User::class }}">User</option>
                        <option value="{{ App\Models\Team::class }}">Team</option>
                        <option value="{{ App\Models\Salesperson::class }}">Salesperson</option>
                        <option value="{{ App\Models\Employee::class }}">Employee</option>
                    </select>
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">
                            <i class="la la-filter"></i>
                        </span>
                    </div>
                </div>
            </div>
            <button class="btn btn-sm btn-primary ml-5 whitespace-no-wrap"
                wire:click="$emit('openModal', 'employee-commissions.form')">
                <i class="flaticon-add icon-md"></i> Add Employee Commission
            </button>
        </div>
    </div>
    <div class="row">
        @if($employeeCommissions->isNotEmpty())
            @foreach ($employeeCommissions as $employeeCommission)
                <div class="col-xl-12">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <!--begin::Top-->
                            <div class="d-flex">
                                <!--begin::Pic-->
                                <div class="flex-shrink-0 mr-7">
                                    @php
                                        switch ($employeeCommission->source_type) {
                                            case App\Models\User::class:
                                                    $model = App\Models\User::find($employeeCommission->source_id);
                                                    $url = $model->file->url ?? null;
                                                break;
                                            case App\Models\Team::class:
                                                    $model = App\Models\Team::find($employeeCommission->source_id);
                                                    $url = $model->file->url ?? null;
                                                break;
                                            case App\Models\Salesperson::class:
                                                    $model = App\Models\Salesperson::find($employeeCommission->source_id);
                                                    $url = $model->user->file->url ?? null;
                                                break;
                                            case App\Models\Employee::class:
                                                    $model = App\Models\Employee::find($employeeCommission->source_id);
                                                    $url = $model->file->url ?? null;
                                                break;
                                        }
                                    @endphp
                                    @if($url)
                                        <a href="{{ $url }}" class="symbol symbol-50 symbol-lg-120" target="_blank">
                                            <img src="{{ $url }}" alt="image" style="
                                                max-height: 120px;
                                                min-height: 120px;
                                                max-width: 120px;
                                                min-width: 120px;
                                                object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($employeeCommission->name) }}</span>
                                        </div>
                                    @endif
                                </div>
                                <!--end::Pic-->
                                <!--begin: Info-->
                                <div class="flex-grow-1">
                                    <!--begin::Title-->
                                    <div class="d-flex align-items-center justify-content-between flex-wrap mt-2">
                                        <!--begin::User-->
                                        <div class="mr-3">
                                            <!--begin::Name-->
                                            <div class="d-flex flex-col line-height-md">
                                                <div class="d-flex align-items-center">
                                                    @switch($employeeCommission->source_type)
                                                        @case(App\Models\User::class)
                                                                <a href="{{ route('users.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                                    {{ $employeeCommission->name }}
                                                                    @if($employeeCommission->is_locked && !$employeeCommission->is_released && !$employeeCommission->is_closed)
                                                                        <i class="fas fa-lock text-warning icon-md ml-2"></i>
                                                                    @elseif ($employeeCommission->is_locked && $employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="flaticon2-correct text-success icon-md ml-2"></i>
                                                                    @elseif($employeeCommission->is_locked && !$employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="fas fa-window-close text-danger icon-md ml-2"></i>
                                                                    @endif
                                                                </a>
                                                            @break
                                                        @case(App\Models\Team::class)
                                                                <a href="{{ route('teams.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                                    {{ $employeeCommission->name }}
                                                                    @if($employeeCommission->is_locked && !$employeeCommission->is_released && !$employeeCommission->is_closed)
                                                                        <i class="fas fa-lock text-warning icon-md ml-2"></i>
                                                                    @elseif ($employeeCommission->is_locked && $employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="flaticon2-correct text-success icon-md ml-2"></i>
                                                                    @elseif($employeeCommission->is_locked && !$employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="fas fa-window-close text-danger icon-md ml-2"></i>
                                                                    @endif
                                                                </a>
                                                            @break
                                                        @case(App\Models\Salesperson::class)
                                                                <a href="{{ route('salespersons.dashboard', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                                    {{ $employeeCommission->name }}
                                                                    @if($employeeCommission->is_locked && !$employeeCommission->is_released && !$employeeCommission->is_closed)
                                                                        <i class="fas fa-lock text-warning icon-md ml-2"></i>
                                                                    @elseif ($employeeCommission->is_locked && $employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="flaticon2-correct text-success icon-md ml-2"></i>
                                                                    @elseif($employeeCommission->is_locked && !$employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="fas fa-window-close text-danger icon-md ml-2"></i>
                                                                    @endif
                                                                </a>
                                                            @break
                                                        @case(App\Models\Employee::class)
                                                                <a href="{{ route('employees.show', $employeeCommission->source_id) }}" class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                                    {{ $employeeCommission->name }}
                                                                    @if($employeeCommission->is_locked && !$employeeCommission->is_released && !$employeeCommission->is_closed)
                                                                        <i class="fas fa-lock text-warning icon-md ml-2"></i>
                                                                    @elseif ($employeeCommission->is_locked && $employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="flaticon2-correct text-success icon-md ml-2"></i>
                                                                    @elseif($employeeCommission->is_locked && !$employeeCommission->is_released && $employeeCommission->is_closed)
                                                                        <i class="fas fa-window-close text-danger icon-md ml-2"></i>
                                                                    @endif
                                                                </a>
                                                            @break
                                                    @endswitch
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <span class="text-dark-50 font-weight-bold">
                                                        {{ class_basename($employeeCommission->source_type) }}
                                                    </span>
                                                    <span class="text-muted mx-2">&#x25CF;</span>
                                                    <span class="text-dark-50 font-weight-bold">
                                                        {{ date('F, Y', strtotime($employeeCommission->month)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <!--end::Name-->
                                        </div>

                                        <!--begin::Actions-->
                                        <div class="my-lg-0 my-1">
                                            <div class="d-flex justify-content-end align-items-center">
                                                <a href="{{ route('employeeCommissions.show', $employeeCommission->id) }}"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View employee commission details" data-toggle="tooltip">
                                                    <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                                @if (!$employeeCommission->is_locked)
                                                    <a wire:click="$emit('openModal', 'employee-commissions.form', {{ json_encode(['employeeCommissionId' => $employeeCommission->id]) }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update employee commission" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                @endif
                                                @if(!$employeeCommission->is_locked)
                                                    <a wire:click="delete({{ $employeeCommission->id }})"
                                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete employee commission" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                @endif
                                                @if(!$employeeCommission->is_locked)
                                                    <a wire:click="lock({{ $employeeCommission->id }})"
                                                        class="btn btn-icon btn-light btn-hover-warning btn-sm mx-1" title="Lock employee commission" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-warning svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <mask fill="white">
                                                                    <use xlink:href="#path-1"/>
                                                                </mask>
                                                                <g/>
                                                                <path d="M7,10 L7,8 C7,5.23857625 9.23857625,3 12,3 C14.7614237,3 17,5.23857625 17,8 L17,10 L18,10 C19.1045695,10 20,10.8954305 20,12 L20,18 C20,19.1045695 19.1045695,20 18,20 L6,20 C4.8954305,20 4,19.1045695 4,18 L4,12 C4,10.8954305 4.8954305,10 6,10 L7,10 Z M12,5 C10.3431458,5 9,6.34314575 9,8 L9,10 L15,10 L15,8 C15,6.34314575 13.6568542,5 12,5 Z" fill="#000000"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                @endif
                                                @if($employeeCommission->is_locked && !$employeeCommission->is_released && (floatval(number_format($employeeCommission->actual_amount / $employeeCommission->target_amount * 100, 2)) >= $employeeCommission->percentage ))
                                                    <button wire:click="mark({{ $employeeCommission->id }})" class="btn btn-sm btn-light-primary mx-1">
                                                        Mark as released
                                                    </button>
                                                @endif
                                                @if($employeeCommission->is_locked && !$employeeCommission->is_closed)
                                                    <button wire:click="close({{ $employeeCommission->id }})" class="btn btn-sm btn-light-success mx-1">
                                                        Mark as closed
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <!--end::Actions-->
                                    </div>
                                    <!--end::Title-->

                                    <div class="d-flex flex-col align-items-start flex-wrap justify-content-between">
                                        @php
                                            $percentage = floatval(number_format($employeeCommission->actual_amount / $employeeCommission->target_amount * 100, 2));
                                        @endphp
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="text-dark-50 mr-2">Commission Type: </span>
                                            <span class="text-dark-75 font-weight-bold">{{ $employeeCommission->commission_type }}</span>
                                        </div>
                                        <div class="flex-grow-1 font-weight-bold text-dark-50 pb-2 pt-1 mr-5">
                                            {{ $employeeCommission->description }}
                                        </div>
                                        <div class="w-100 d-flex mt-0">
                                            <span class="font-weight-bold mr-4">Progress</span>
                                            <div class="progress progress-xs mt-2 mb-2 flex-shrink-0 w-300px">
                                                @if($percentage <= 25)
                                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                @elseif($percentage >= 26 && $percentage <= 50)
                                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                @elseif($percentage >= 51 && $percentage <= 99)
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                @elseif($percentage >= 100)
                                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%;" aria-valuenow="50" aria-valuemin="0" aria-valuemax="100"></div>
                                                @endif
                                            </div>
                                            <span class="font-weight-bolder text-dark-75 ml-4">{{ $percentage }}%</span>
                                        </div>
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="text-dark-50 mr-1">
                                                Created by:
                                            </span>
                                            <span class="text-dark-75 font-weight-bold">
                                                @php
                                                    $user = App\Models\User::find($employeeCommission->created_by);
                                                @endphp
                                                {{ $user->name }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <!--end::Info-->
                            </div>
                            <!--begin::Separator-->
                            <div class="separator separator-solid my-7"></div>
                            <!--end::Separator-->
                            <!--begin::Bottom-->
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <!--begin: Item-->
                                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                                    <span class="mr-4">
                                        <i class="flaticon2-percentage icon-2x text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Target Percentage</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">{{ floatval(number_format($employeeCommission->percentage, 2)) }}%</span>
                                    </div>
                                </div>
                                <!--end: Item-->
                                <!--begin: Item-->
                                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                                    <span class="mr-4">
                                        <i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Target Amount</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">@money($employeeCommission->target_amount, 'PHP')</span>
                                    </div>
                                </div>
                                <!--end: Item-->
                                <!--begin: Item-->
                                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                                    <span class="mr-4">
                                        <i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Actual Amount</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">@money($employeeCommission->actual_amount, 'PHP')</span>
                                    </div>
                                </div>
                                <!--end: Item-->
                                <!--begin: Item-->
                                <div class="d-flex align-items-center flex-lg-fill mr-5 my-1">
                                    <span class="mr-4">
                                        <i class="flaticon-coins icon-2x text-muted font-weight-bold"></i>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Commission Amount</span>
                                        <span class="font-weight-bolder font-size-h5">
                                        <span class="text-dark-50 font-weight-bold">@money($employeeCommission->commission_amount, 'PHP')</span>
                                    </div>
                                </div>
                                <!--end: Item-->
                                
                                @if($employeeCommission->source_type == App\Models\Team::class)
                                    @php
                                        $team = App\Models\Team::find($employeeCommission->source_id);
                                        $members = $team->users()->orderByDesc('id')->take(5)->get();
                                    @endphp
                                    <!--begin: Item-->
                                    <div class="d-flex align-items-center flex-lg-fill my-1">
                                        <span class="mr-4">
                                            <i class="flaticon-network icon-2x text-muted font-weight-bold"></i>
                                        </span>
                                        @if($members->isNotEmpty())
                                            <div class="d-flex flex-col align-items-center">
                                                <div class="symbol-group symbol-hover">
                                                    @foreach ($members as $member)
                                                        @if ($member->file)
                                                            <div class="symbol symbol-30 symbol-circle" data-toggle="tooltip" title="{{ $member->name }}">
                                                                <img alt="Pic" src="{{ $member->file->url }}" style="min-width: 30px; max-width:30x; min-height: 30px; max-height:30x; object-fit: cover;">
                                                            </div>
                                                        @else
                                                            <div class="symbol symbol-circle symbol-30 symbol-lg-30 symbol-light-primary" data-toggle="tooltip" title="{{ $member->name }}">
                                                                <span class="text-sm symbol-label font-weight-boldest">{{ getNameInitials($member->name) }}</span>
                                                            </div>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <a href="{{ route('teams.show', $team->id) }}" target="_blank" class="font-weight-bold mt-1 text-sm">
                                                    View Members
                                                </a>
                                            </div>
                                        @else
                                            <div class="d-flex flex-col align-items-center">
                                                <span class="text-muted">No team member yet.</span>
                                                <a href="{{ route('teams.show', $team->id) }}" target="_blank" class="font-weight-bold mt-1 text-sm">
                                                    Add Member
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <!--end: Item-->
                                @endif
                            </div>
                            <!--end::Bottom-->
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="w-100 d-flex justify-content-center">
                {{ $employeeCommissions->links() }}
            </div>
        @else
            <div class="w-100 d-flex justify-content-center">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px"
                            viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24" />
                                <path
                                    d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                    fill="#000000" opacity="0.3" />
                                <path
                                    d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                    fill="#000000" />
                            </g>
                        </svg>
                    </span>
                    @if ($search)
                        <span class="text-lg text-dark mt-5">There are no results found for
                            <strong>"{{ $search }}"</strong>.</span>
                    @else
                        <span class="text-lg text-dark mt-5">There are currently no employee commissions.</span>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        renderSourceSelect();

        function renderSourceSelect()
        {
            $('#filter-by-source').select2({
                placeholder: 'Select source.',
                width: '200px',
                allowClear: false,
            });

            $('#filter-by-source').on('change', function(e) {
                @this.set('selectedSource', e.target.value);
            });
        }
    });
</script>
@endpush
