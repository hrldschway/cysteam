<div class="w-100">
    <div class="w-100 d-flex justify-content-between align-items-center mb-8">
        <h2 class="text-dark-75 mb-0">Salesperson Commissions</h2>
    </div>
    <div class="row">
        @if($salespersonCommissions->isNotEmpty())
            @foreach ($salespersonCommissions as $salespersonCommission)
                <div class="col-xl-12">
                    <div class="card card-custom gutter-b">
                        <div class="card-body">
                            <!--begin::Top-->
                            <div class="d-flex">
                                <!--begin::Pic-->
                                <div class="flex-shrink-0 mr-7">
                                    @php
                                        $model = App\Models\Salesperson::find($salesperson->id);
                                        $url = $model->user->file->url ?? null;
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
                                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($salespersonCommission->name) }}</span>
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
                                                    <a href="{{ route('salespersons.dashboard', $salespersonCommission->source_id) }}" class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                        {{ $salespersonCommission->name }}
                                                        @if($salespersonCommission->is_locked && !$salespersonCommission->is_released && !$salespersonCommission->is_closed)
                                                            <i class="fas fa-lock text-warning icon-md ml-2"></i>
                                                        @elseif ($salespersonCommission->is_locked && $salespersonCommission->is_released && $salespersonCommission->is_closed)
                                                            <i class="flaticon2-correct text-success icon-md ml-2"></i>
                                                        @elseif($salespersonCommission->is_locked && !$salespersonCommission->is_released && $salespersonCommission->is_closed)
                                                            <i class="fas fa-window-close text-danger icon-md ml-2"></i>
                                                        @endif
                                                    </a>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <span class="text-dark-50 font-weight-bold">
                                                        {{ class_basename($salespersonCommission->source_type) }}
                                                    </span>
                                                    <span class="text-muted mx-2">&#x25CF;</span>
                                                    <span class="text-dark-50 font-weight-bold">
                                                        {{ date('F, Y', strtotime($salespersonCommission->month)) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <!--end::Name-->
                                        </div>

                                        <!--begin::Actions-->
                                        <div class="my-lg-0 my-1">
                                            <div class="d-flex justify-content-end align-items-center">
                                                <a href="{{ route('employeeCommissions.show', $salespersonCommission->id) }}"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View employee commission details" data-toggle="tooltip">
                                                    <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            </div>
                                        </div>
                                        <!--end::Actions-->
                                    </div>
                                    <!--end::Title-->

                                    <div class="d-flex flex-col align-items-start flex-wrap justify-content-between">
                                        @php
                                            $percentage = floatval(number_format($salespersonCommission->actual_amount / $salespersonCommission->target_amount * 100, 2));
                                        @endphp
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="text-dark-50 mr-2">Commission Type: </span>
                                            <span class="text-dark-75 font-weight-bold">{{ $salespersonCommission->commission_type }}</span>
                                        </div>
                                        <div class="flex-grow-1 font-weight-bold text-dark-50 pb-2 pt-1 mr-5">
                                            {{ $salespersonCommission->description }}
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
                                                    $user = App\Models\User::find($salespersonCommission->created_by);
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
                                        <span class="text-dark-50 font-weight-bold">{{ floatval(number_format($salespersonCommission->percentage, 2)) }}%</span>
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
                                        <span class="text-dark-50 font-weight-bold">@money($salespersonCommission->target_amount, 'PHP')</span>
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
                                        <span class="text-dark-50 font-weight-bold">@money($salespersonCommission->actual_amount, 'PHP')</span>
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
                                        <span class="text-dark-50 font-weight-bold">@money($salespersonCommission->commission_amount, 'PHP')</span>
                                    </div>
                                </div>
                                <!--end: Item-->
                            </div>
                            <!--end::Bottom-->
                        </div>
                    </div>
                </div>
            @endforeach
            <div class="w-100 d-flex justify-content-center">
                {{ $salespersonCommissions->links() }}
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
                    <span class="text-lg text-dark mt-5">There are currently no salesperson commissions.</span>
                </div>
            </div>
        @endif
    </div>
</div>
