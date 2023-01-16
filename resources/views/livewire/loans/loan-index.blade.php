<div class="col-md-12">
    <div class="row">
        <div class="col-lg-9 pl-0">
            <div class="card card-custom  gutter-b">
                <div class="card-header border-0 pt-5 d-flex align-items-center justify-content-between">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="card-label font-weight-bolder text-dark">
                            Loans
                        </span>
                    </h3>
                    <div class="d-flex align-items-center">
                        <div wire:ignore>
                            <div class="input-group mr-5">
                                <select wire:model="selectedState" name="state" id="state"
                                    class="form-control searchable-select" style="width: 200px">
                                    <option value="All">
                                        All
                                    </option>
                                    @foreach ($loanStates as $loanState)
                                        <option value="{{ $loanState }}">
                                            {{ $loanState }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text" type="submit">
                                        Status
                                    </span>
                                </div>
                            </div>
                        </div>
    
                        <div class="dropdown dropdown-inline">
                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                <i class="ki ki-bold-more-ver"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                <ul class="navi navi-hover">
                                    <li class="navi-item">
                                        <a class="navi-link cursor-pointer" wire:click="createLoan">
                                            <span class="navi-icon mr-1"><i class="la la-plus"></i></span>
                                            <span class="navi-text">Create Loan</span>
                                        </a>
                                    </li>
        
                                    <li class="navi-item">
                                        <a href="{{ route('loans.loansExport', [$borrowerId, 'selectedState' => $selectedState]) }}" target="_blank"
                                            class="navi-link cursor-pointer" title="Export">
                                            <span class="navi-icon mr-1"><i class="la la-file-export"></i></span>
                                            <span class="navi-text">Export File</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
    
                <div class="card-body">
                    @if ($loans->isNotEmpty())
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="table-responsive">
                                        <table class="table table-borderless table-vertical-center table-head-custom table-head-bg">
                                            <thead>
                                                <th class="whitespace-no-wrap">Principal Amount</th>
                                                <th>Interest</th>
                                                <th>Vat</th>
                                                <th>Total</th>
                                                <th>Balance</th>
                                                <th>State</th>
                                                <th></th>
                                            </thead>
                                            <tbody>
                                                @foreach ($loans as $loan)
                                                    <tr>
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->amount ?? 0, 'PHP')
                                                            </span>
                                                        </td>
    
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_interest ?? 0, 'PHP')
                                                            </span>
                                                        </td>
    
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_vat ?? 0, 'PHP')
                                                            </span>
                                                        </td>
    
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->total_amount ?? 0, 'PHP')
                                                            </span>
                                                        </td>
    
                                                        <td>
                                                            <span class="d-block font-weight-bold">
                                                                @money($loan->balance ?? 0, 'PHP')
                                                            </span>
                                                        </td>
    
                                                        <td>
                                                            @switch($loan->state)
                                                                @case(App\Enums\LoanState::PROCESSING)
                                                                    <div class="label label-lg label-light-warning label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::OPEN)
                                                                    <div class="label label-lg label-light-primary label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::FULLY_PAID)
                                                                    <div class="label label-lg label-light-success label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::DEFAULT)
                                                                    <div class="label label-lg label-light-info label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::NOT_TAKEN_UP)
                                                                    <div class="label label-lg label-light-secondary label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::APPROVED)
                                                                    <div class="label label-lg label-light-success label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                                @case(App\Enums\LoanState::REJECTED)
                                                                    <div class="label label-lg label-light-danger label-inline">
                                                                        {{ $loan->state }}
                                                                    </div>
                                                                    @break
                                                            @endswitch
                                                        </td>
    
                                                        <td class="text-right">
                                                            <div class="d-flex justify-content-end align-items-center">
                                                                <a href="{{ route('loans.show', $loan->id) }}"
                                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                    <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Visible.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                            <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                            <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                                        </g>
                                                                    </svg><!--end::Svg Icon--></span>
                                                                </a>
        
                                                                @if($loan->loanApplication)
                                                                    @if($loan->loanApplication->state == App\Enums\BorrowerApplicationState::IN_PROGRESS || 
                                                                        $loan->loanApplication->state == App\Enums\BorrowerApplicationState::REJECTED)
                                                                        <a wire:click="editLoan({{ $loan->id }})"
                                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                            <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                                    <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                                                    <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                                </g>
                                                                            </svg><!--end::Svg Icon--></span>
                                                                        </a>
                                                                    @endif
                                                                @endif
        
                                                                <a wire:click="confirmDeleteLoan({{ $loan->id }})"
                                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                            <rect x="0" y="0" width="24" height="24"/>
                                                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                                        </g>
                                                                    </svg><!--end::Svg Icon--></span>
                                                                </a>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
      
                                        @if(method_exists($loans, 'links'))
                                        <div class="d-flex justify-content-center">
                                          {{ $loans->links() }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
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
                                <span class="text-lg text-dark mt-5">There are currently no loans.</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-3 d-flex flex-col pr-0">
            <div class="card card-custom gutter-b">
                <div class="card-header border-0 pt-5">
                    <h5 class="card-title font-weight-bolder">
                        Payment Loan Progress
                    </h5>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="flex-grow-1" style="position: relative;">
                        <div id="kt_mixed_widget_14_chart" style="height: 200px; min-height: 178.7px;">
                            <div id="apexchartsj09ezwmo" class="apexcharts-canvas apexchartsj09ezwmo apexcharts-theme-light"
                                style="width: 208px; height: 178.7px;"><svg id="SvgjsSvg1116" width="208" height="178.7"
                                    xmlns="http://www.w3.org/2000/svg" version="1.1"
                                    xmlns:xlink="http://www.w3.org/1999/xlink" xmlns:svgjs="http://svgjs.com/svgjs"
                                    class="apexcharts-svg" xmlns:data="ApexChartsNS" transform="translate(0, 0)"
                                    style="background: transparent;">
                                    <g id="SvgjsG1118" class="apexcharts-inner apexcharts-graphical"
                                        transform="translate(17, 0)">
                                        <defs id="SvgjsDefs1117">
                                            <clipPath id="gridRectMaskj09ezwmo">
                                                <rect id="SvgjsRect1120" width="182" height="200" x="-3"
                                                    y="-1" rx="0" ry="0" opacity="1"
                                                    stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff">
                                                </rect>
                                            </clipPath>
                                            <clipPath id="gridRectMarkerMaskj09ezwmo">
                                                <rect id="SvgjsRect1121" width="180" height="202" x="-2"
                                                    y="-2" rx="0" ry="0" opacity="1"
                                                    stroke-width="0" stroke="none" stroke-dasharray="0" fill="#fff">
                                                </rect>
                                            </clipPath>
                                        </defs>
                                        <g id="SvgjsG1122" class="apexcharts-radialbar">
                                            <g id="SvgjsG1123">
                                                <g id="SvgjsG1124" class="apexcharts-tracks">
                                                    <g id="SvgjsG1125" class="apexcharts-radialbar-track apexcharts-track"
                                                        rel="1">
                                                        <path id="apexcharts-radialbarTrack-0"
                                                            d="M 88 26.60792682926828 A 61.39207317073172 61.39207317073172 0 1 1 87.98928506193984 26.607927764323023"
                                                            fill="none" fill-opacity="1"
                                                            stroke="rgba(201,247,245,0.85)" stroke-opacity="1"
                                                            stroke-linecap="round" stroke-width="8.97439024390244"
                                                            stroke-dasharray="0" class="apexcharts-radialbar-area"
                                                            data:pathOrig="M 88 26.60792682926828 A 61.39207317073172 61.39207317073172 0 1 1 87.98928506193984 26.607927764323023">
                                                        </path>
                                                    </g>
                                                </g>
                                                <g id="SvgjsG1127">
                                                    <g id="SvgjsG1131" class="apexcharts-series apexcharts-radial-series"
                                                        seriesName="Progress" rel="1" data:realIndex="0">
                                                        <path id="SvgjsPath1132"
                                                            d="M 88 26.60792682926828 A 61.39207317073172 61.39207317073172 0 1 1 26.757474833957374 92.28249454023158"
                                                            fill="none" fill-opacity="0.85"
                                                            stroke="rgba(27,197,189,0.85)" stroke-opacity="1"
                                                            stroke-linecap="round" stroke-width="8.97439024390244"
                                                            stroke-dasharray="0"
                                                            class="apexcharts-radialbar-area apexcharts-radialbar-slice-0"
                                                            data:angle="266" data:value="74" index="0"
                                                            j="0"
                                                            data:pathOrig="M 88 26.60792682926828 A 61.39207317073172 61.39207317073172 0 1 1 26.757474833957374 92.28249454023158">
                                                        </path>
                                                    </g>
                                                    <circle id="SvgjsCircle1128" r="56.9048780487805" cx="88"
                                                        cy="88" class="apexcharts-radialbar-hollow"
                                                        fill="transparent"></circle>
                                                    <g id="SvgjsG1129" class="apexcharts-datalabels-group"
                                                        transform="translate(0, 0) scale(1)" style="opacity: 1;"><text
                                                            id="SvgjsText1130" font-family="Helvetica, Arial, sans-serif"
                                                            x="88" y="100" text-anchor="middle"
                                                            dominant-baseline="auto" font-size="30px" font-weight="700"
                                                            fill="#5e6278"
                                                            class="apexcharts-text apexcharts-datalabel-value"
                                                            style="font-family: Helvetica, Arial, sans-serif;">74%</text>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                        <line id="SvgjsLine1133" x1="0" y1="0" x2="176"
                                            y2="0" stroke="#b6b6b6" stroke-dasharray="0" stroke-width="1"
                                            class="apexcharts-ycrosshairs"></line>
                                        <line id="SvgjsLine1134" x1="0" y1="0" x2="176"
                                            y2="0" stroke-dasharray="0" stroke-width="0"
                                            class="apexcharts-ycrosshairs-hidden"></line>
                                    </g>
                                    <g id="SvgjsG1119" class="apexcharts-annotations"></g>
                                </svg>
                                <div class="apexcharts-legend"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="w-100 d-flex justify-content-end">
                <div class="w-100 bg-white rounded d-flex justify-content-end p-5">
                    <div class="w-100 d-flex flex-col">
                        <h5 class="card-label">
                            Due Dates
                        </h5>
                        <div class="w-100 d-flex flex-col">
                            <span class="text-dark font-weight-bolder text-lg mb-2">Today</span>
                            <div class="d-flex flex-col rounded">
                                <!--begin::Title-->
                                <div class="d-flex flex-column flex-grow-1 mr-2">
                                    <span target="_blank"
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 16, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <!--end::Title-->
                            </div>
                        </div>
            
                        <div class="border-top my-3"></div>
            
                        <div class="w-100 d-flex flex-col">
                            <span class="text-dark font-weight-bolder text-lg mb-2">This Week</span>
                            <div class="d-flex flex-col rounded">
                                <!--begin::Title-->
                                <div class="d-flex flex-column flex-grow-1 mr-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 16, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 mr-2 mb-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 18, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 mr-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 20, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <!--end::Title-->
                            </div>
                        </div>
            
                        <div class="border-top my-3"></div>
        
                        <div class="w-100 d-flex flex-col">
                            <span class="text-dark font-weight-bolder text-lg mb-2">This Month</span>
                            <div class="d-flex flex-col rounded">
                                <!--begin::Title-->
                                <div class="d-flex flex-column flex-grow-1 mr-2 mb-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 16, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 mr-2 mb-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 18, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 mr-2 mb-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 20, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <div class="d-flex flex-column flex-grow-1 mr-2">
                                    <span
                                        class="font-weight-bolder text-dark-75 text-md">
                                        January 30, 2022
                                    </span>
                                    <span
                                        class="text-dark-50 text-sm">
                                        For testing only.
                                    </span>
                                </div>
                                <!--end::Title-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#state').on('change', function(e) {
            @this.set('selectedState', e.target.value);
        });
    </script>
@endpush