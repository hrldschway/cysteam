<div>
    <div class="col-md-12 d-flex px-0">
        <div class="col-md-4 pl-0">
            <div class="card card-custom">
                <div class="card-body">
                    <div class="d-flex">
                        @if ($asset->url)
                            <div class="mr-5">
                                <a href="{{ $asset->url }}" target="_blank"
                                    class="symbol symbol-60 symbol-lg-60 border border-muted">
                                    <img src="{{ $asset->url }}" alt="image"
                                        style="
                                    max-height: 60px;
                                    min-height: 60px;
                                    max-width: 60px;
                                    min-width: 60px;
                                    object-fit: cover;">
                                </a>
                            </div>
                        @else
                            <div class="symbol symbol-light-primary symbol-60 mr-5 align-self-start align-self-xxl-center">
                                <span class="text-lg symbol-label font-weight-boldest">
                                    {{ getNameInitials($asset->name) }}
                                </span>
                            </div>
                        @endif
                        <div class="d-flex flex-col">
                            <div class="line-height-md mb-1">
                                <a href="#" class="font-weight-bolder font-size-h5 text-dark-75 text-hover-primary">{{ $asset->name }}</a>
                                <div class="text-muted text-sm">{{ $asset->description ?? '' }}</div>
                            </div>
                            <div class="d-flex align-items-center">
                                @switch($asset->status)
                                    @case(App\Enums\AssetStatus::ACTIVE)
                                        <span class="label label-success label-inline mr-2">{{ $asset->status }}</span>
                                        @break
                                    @case(App\Enums\AssetStatus::MAINTENANCE)
                                        <span class="label label-primary label-inline mr-2">{{ $asset->status }}</span>
                                        @break
                                    @case(App\Enums\AssetStatus::DECOMMISSIONED)
                                        <span class="label label-warning label-inline mr-2">{{ $asset->status }}</span>
                                        @break
                                    @case(App\Enums\AssetStatus::INACTIVE)
                                        <span class="label label-danger label-inline mr-2">{{ $asset->status }}</span>
                                        @break
                                @endswitch
                                <span class="text-dark-50 font-weight-bold text-sm" data-title="Purchase date" data-toggle="tooltip">
                                    {{ date('F j, Y', strtotime($asset->purchase_date)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="pt-5 pb-3">
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="font-weight-bold mr-2">Category:</span>
                            <a href="{{ route('assets.categoryDetails', $asset->asset_category_id) }}" class="text-muted text-hover-primary">
                                {{ $asset->assetCategory->name }}
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="font-weight-bold mr-2">Location:</span>
                            <a href="{{ route('assets.locationDetails', $asset->asset_location_id) }}" class="text-muted text-hover-primary">
                                {{ $asset->assetLocation->name }}
                            </a>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            @php
                                $employee = App\Models\Employee::find($asset->assign_to);
                            @endphp
                            <span class="font-weight-bold mr-2">Assign To:</span>
                            @if($asset->assign_to)
                                <a href="{{ route('employees.show', $asset->assign_to) }}" class="text-muted text-hover-primary">
                                    {{ $employee->full_name }}
                                </a>
                            @endif
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <span class="font-weight-bold mr-2">Purchase Price:</span>
                            <span class="text-muted">
                                @money($asset->purchase_price, 'PHP')
                            </span>
                        </div>
                        @if($asset->tag)
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="font-weight-bold mr-2">Tag:</span>
                                <span class="text-muted">
                                    {{ $asset->tag }}
                                </span>
                            </div>
                        @endif
                        @if($asset->serial_number)
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="font-weight-bold mr-2">Serial Number:</span>
                                <span class="text-muted">
                                    {{ $asset->serial_number }}
                                </span>
                            </div>
                        @endif
                        @if($asset->manufacturer)
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="font-weight-bold mr-2">Manufacturer:</span>
                                <span class="text-muted">
                                    {{ $asset->manufacturer }}
                                </span>
                            </div>
                        @endif
                        @if($asset->model)
                            <div class="d-flex align-items-center justify-content-between mb-1">
                                <span class="font-weight-bold mr-2">Model:</span>
                                <span class="text-muted">
                                    {{ $asset->model }}
                                </span>
                            </div>
                        @endif
                    </div>
                    <div class="border-top border-muted py-3"></div>
                    <div class="navi navi-bold navi-hover navi-active navi-link-rounded">
                        <div class="navi-item mb-2">
                            <div wire:click="changeNavDisplay('maintenances')" 
                                class="navi-link py-4 cursor-pointer @if ($selectedNav == 'maintenances') active @endif">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/User.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M15.9497475,3.80761184 L13.0246125,6.73274681 C12.2435639,7.51379539 12.2435639,8.78012535 13.0246125,9.56117394 L14.4388261,10.9753875 C15.2198746,11.7564361 16.4862046,11.7564361 17.2672532,10.9753875 L20.1923882,8.05025253 C20.7341101,10.0447871 20.2295941,12.2556873 18.674559,13.8107223 C16.8453326,15.6399488 14.1085592,16.0155296 11.8839934,14.9444337 L6.75735931,20.0710678 C5.97631073,20.8521164 4.70998077,20.8521164 3.92893219,20.0710678 C3.1478836,19.2900192 3.1478836,18.0236893 3.92893219,17.2426407 L9.05556629,12.1160066 C7.98447038,9.89144078 8.36005124,7.15466739 10.1892777,5.32544095 C11.7443127,3.77040588 13.9552129,3.26588995 15.9497475,3.80761184 Z" fill="#000000"/>
                                                <path d="M16.6568542,5.92893219 L18.0710678,7.34314575 C18.4615921,7.73367004 18.4615921,8.36683502 18.0710678,8.75735931 L16.6913928,10.1370344 C16.3008685,10.5275587 15.6677035,10.5275587 15.2771792,10.1370344 L13.8629656,8.7228208 C13.4724413,8.33229651 13.4724413,7.69913153 13.8629656,7.30860724 L15.2426407,5.92893219 C15.633165,5.5384079 16.26633,5.5384079 16.6568542,5.92893219 Z" fill="#000000" opacity="0.3"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Maintenances</span>
                            </div>
                        </div>
                        <div class="navi-item mb-2">
                            <div wire:click="changeNavDisplay('expenses')" 
                                class="navi-link py-4 cursor-pointer @if ($selectedNav == 'expenses') active @endif">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Code/Compiling.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <circle fill="#000000" opacity="0.3" cx="20.5" cy="12.5" r="1.5"/>
                                                <rect fill="#000000" opacity="0.3" transform="translate(12.000000, 6.500000) rotate(-15.000000) translate(-12.000000, -6.500000) " x="3" y="3" width="18" height="7" rx="1"/>
                                                <path d="M22,9.33681558 C21.5453723,9.12084552 21.0367986,9 20.5,9 C18.5670034,9 17,10.5670034 17,12.5 C17,14.4329966 18.5670034,16 20.5,16 C21.0367986,16 21.5453723,15.8791545 22,15.6631844 L22,18 C22,19.1045695 21.1045695,20 20,20 L4,20 C2.8954305,20 2,19.1045695 2,18 L2,6 C2,4.8954305 2.8954305,4 4,4 L20,4 C21.1045695,4 22,4.8954305 22,6 L22,9.33681558 Z" fill="#000000"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Expenses</span>
                            </div>
                        </div>
                        <div class="navi-item mb-2">
                            <a href="/assets/{{ $asset->id }}?selectedNav={{ urldecode('supporting-files') }}"
                                class="navi-link py-4 cursor-pointer @if ($selectedNav == 'supporting-files') active @endif">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Shield-user.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"/>
                                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                <rect fill="#000000" x="6" y="11" width="9" height="2" rx="1"/>
                                                <rect fill="#000000" x="6" y="15" width="5" height="2" rx="1"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Supporting Files</span>
                                <span class="navi-label">
                                    <span class="label label-light-warning label-rounded font-weight-bold">{{ $asset->files->count() }}</span>
                                </span>
                            </a>
                        </div>
                        <div class="navi-item mb-2">
                            <div wire:click="changeNavDisplay('comments')" 
                                class="navi-link py-4 cursor-pointer @if ($selectedNav == 'comments') active @endif">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Shield-user.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path opacity="0.3" fill-rule="evenodd" clip-rule="evenodd" d="M14.4862 18L12.7975 21.0566C12.5304 21.54 11.922 21.7153 11.4386 21.4483C11.2977 21.3704 11.1777 21.2597 11.0887 21.1255L9.01653 18H5C3.34315 18 2 16.6569 2 15V6C2 4.34315 3.34315 3 5 3H19C20.6569 3 22 4.34315 22 6V15C22 16.6569 20.6569 18 19 18H14.4862Z" fill="black"/>
                                                <path fill-rule="evenodd" clip-rule="evenodd" d="M6 7H15C15.5523 7 16 7.44772 16 8C16 8.55228 15.5523 9 15 9H6C5.44772 9 5 8.55228 5 8C5 7.44772 5.44772 7 6 7ZM6 11H11C11.5523 11 12 11.4477 12 12C12 12.5523 11.5523 13 11 13H6C5.44772 13 5 12.5523 5 12C5 11.4477 5.44772 11 6 11Z" fill="black"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Comments</span>
                                <span class="navi-label">
                                    <span class="label label-light-warning label-rounded font-weight-bold">{{ number_format($commentsCount) }}</span>
                                </span>
                            </div>
                        </div>
                        <div class="navi-item mb-2">
                            <a href="/assets/{{ $asset->id }}?selectedNav={{ urldecode('upload-image') }}"
                                class="navi-link py-4 cursor-pointer @if ($selectedNav == 'upload-image') active @endif">
                                <span class="navi-icon mr-2">
                                    <span class="svg-icon">
                                        <!--begin::Svg Icon | path:assets/media/svg/icons/Communication/Shield-user.svg-->
                                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <polygon points="0 0 24 0 24 24 0 24"/>
                                                <rect fill="#000000" opacity="0.3" x="2" y="4" width="20" height="16" rx="2"/>
                                                <polygon fill="#000000" opacity="0.3" points="4 20 10.5 11 17 20"/>
                                                <polygon fill="#000000" points="11 20 15.5 14 20 20"/>
                                                <circle fill="#000000" opacity="0.3" cx="18.5" cy="8.5" r="1.5"/>
                                            </g>
                                        </svg>
                                        <!--end::Svg Icon-->
                                    </span>
                                </span>
                                <span class="navi-text font-size-lg">Upload Image</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8 pr-0">
            <div wire:loading class="w-100 card card-custom">
                <div class="card-body">
                    <div class="col-md-12 mt-6">
                        <div class="w-100 d-flex flex-col justify-content-center align-items-center">
                            <span class="spinner spinner-track spinner-primary spinner-lg mr-10" role="status" aria-hidden="true"></span>
                            <span class="text-dark-75 text-xl mt-7">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <div wire:loading.remove>
                @switch($selectedNav)
                    @case('maintenances')
                        @livewire('assets.maintenances.index', ['assetId' => $asset->id])
                        @break
                    @case('expenses')
                        @livewire('assets.expenses.index', ['assetId' => $asset->id])
                        @break
                    @case('supporting-files')
                        @livewire('supporting-files.index', ['fileId' => $asset->id, 'fileType' => get_class($asset)])
                        @break
                    @case('comments')
                        @livewire('comments.index', ['modelId' => $asset->id, 'modelType' => get_class($asset)])
                        @break
                    @case('upload-image')
                        @livewire('assets.upload-image.index', ['imageId' => $asset->id, 'model' => get_class($asset)])
                        @break
                @endswitch
            </div>
        </div>
    </div>
</div>
