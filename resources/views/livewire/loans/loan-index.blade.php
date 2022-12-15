<div class="row">
    <div class="col-lg-8">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label font-weight-bolder text-dark">
                        Loans
                    </span>
                </h3>

                <div class="card-toolbar">
                    <button class="btn btn-primary" wire:click="createLoan">
                        <i class="icon-sm la la-plus"></i> Create Loan
                    </button>
                </div>
            </div>

            <div class="card-body">
                @if ($loans->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-borderless table-vertical-center">
                                        <tbody>
                                            @foreach ($loans as $loan)
                                                <tr>
                                                    <td>
                                                        <span class="d-block font-weight-bolder">
                                                            @money($loan->amount ?? 0, 'PHP')
                                                        </span>
                                                        <a class="d-block text-muted font-weight-bold text-hover-primary"
                                                            href="#">
                                                            Loan Amount
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <span class="d-block font-weight-bolder">
                                                            @money(1000 ?? 0, 'PHP')
                                                        </span>
                                                        <a class="d-block text-muted font-weight-bold text-hover-primary"
                                                            href="#">
                                                            Amount Due
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <span class="d-block font-weight-bolder">
                                                            {{ date('F j, Y', strtotime('2023-3-3')) }}
                                                        </span>
                                                        <a class="d-block text-muted font-weight-bold text-hover-primary"
                                                            href="#">
                                                            Due Date
                                                        </a>
                                                    </td>

                                                    <td>
                                                        <span class="d-block font-weight-bolder">
                                                            @money(10000 ?? 0, 'PHP')
                                                        </span>
                                                        <a class="d-block text-muted font-weight-bold text-hover-primary"
                                                            href="#">
                                                            Running Balance
                                                        </a>
                                                    </td>

                                                    <td class="text-right">
                                                        <a href="{{ route('loans.show', $loan->id) }}"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                <i class="la la-eye text-primary"></i>
                                                            </span>
                                                        </a>

                                                        <a wire:click="editLoan({{ $loan->id }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                <i class="la la-pencil text-primary"></i>
                                                            </span>
                                                        </a>

                                                        <a wire:click="confirmDeleteLoan({{ $loan->id }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                            <span class="svg-icon svg-icon-md svg-icon-primary">
                                                                <i class="la la-trash text-danger"></i>
                                                            </span>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <h1 class="text-center">
                        @if ($search)
                            No Loan Found
                        @else
                            There are currently no loans.
                        @endif
                    </h1>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-custom card-stretch gutter-b">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title font-weight-bolder">
                    Payment Loan Progress
                </h3>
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
                    <div class="resize-triggers">
                        <div class="expand-trigger">
                            <div style="width: 209px; height: 201px;"></div>
                        </div>
                        <div class="contract-trigger"></div>
                    </div>
                </div>
                <div class="pt-5">
                    <a href="#" class="btn btn-success btn-shadow-hover font-weight-bolder w-100 py-3">
                        Generate Report
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
