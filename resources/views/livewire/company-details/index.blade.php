<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Company Details
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    @php
                        $companyDetailName = App\Models\CompanyDetail::where('type', App\Enums\CompanyDetailType::NAME())->first()
                    @endphp
                    @if($companyDetailName)
                        @livewire('upload-image.upload-image', ['imageId' => $companyDetailName->id, 'model' => App\Models\CompanyDetail::class])
                    @endif
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            @foreach($companyDetailTypes as $companyDetailType)
                                @if($companyDetailType != App\Enums\CompanyDetailType::LOGO() && 
                                    $companyDetailType != App\Enums\CompanyDetailType::MAINTENANCE() &&
                                    $companyDetailType != App\Enums\CompanyDetailType::ALERT_MESSAGE() &&
                                    $companyDetailType != App\Enums\CompanyDetailType::SUBSCRIPTION())
                                    <tr>
                                        <td class="whitespace-no-wrap" style="width: 30%;">
                                            <span class="text-muted"> {{ $companyDetailType }}:</span>
                                        </td>
                                        <td style="width: 50%">
                                            @php $companyDetail = App\Models\CompanyDetail::where('type', $companyDetailType)->first() @endphp
                                            @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $companyDetailType))
                                                @if(strpos($companyDetail->content, ':') !== false)
                                                    @php $content = explode(':', $companyDetail->content) @endphp
                                                    {{ $content[0] }} - ({{ $content[1] }})
                                                @else
                                                    {{ $companyDetail->content }}
                                                @endif
                                            @endif
                                        </td>
                                        <td width="width: 20%" class="d-flex justify-content-end">
                                            @if($companyDetail)
                                                <a wire:click="$emit('openModal', 'company-details.form', {{ json_encode(['detailType' => 'Company', 'companyDetailType' => $companyDetailType, 'companyDetailId' => $companyDetail->id]) }})" 
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                    <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                            <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                                <a wire:click="delete({{ $companyDetail->id }})"
                                                    class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1">
                                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            @else
                                                <a wire:click="$emit('openModal', 'company-details.form', {{ json_encode(['detailType' => 'Company', 'companyDetailType' => $companyDetailType]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-2">
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                            @if($isDisplay)
                                <tr>
                                    <td class="whitespace-no-wrap" style="width: 30%;">
                                        <span class="text-muted"> Subscription:</span>
                                    </td>
                                    <td style="width: 50%">
                                        Past due
                                    </td>
                                    <td width="width: 20%" class="d-flex justify-content-end">
                                        <a href="{{ route('subscriptionPayments.show', $subscriptionPayment->id) }}" 
                                            class="btn btn-sm btn-primary">
                                            VIEW BILL
                                        </a>
                                    </td>
                                </tr>
                            @endif
                            @if(auth()->user()->hasAnyRole(['Super Admin']))
                                <tr>
                                    <td class="whitespace-no-wrap" style="width: 30%;">
                                        <span class="text-muted"> Maintenance:</span>
                                    </td>
                                    <td style="width: 50%">
                                        @php 
                                            $type = App\Enums\CompanyDetailType::MAINTENANCE();
                                            $companyDetail = App\Models\CompanyDetail::where('type', $type)->first() 
                                        @endphp
                                        @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $type))
                                            @if(strpos($companyDetail->content, ':') !== false)
                                                @php $content = explode(':', $companyDetail->content) @endphp
                                                {{ $content[0] }} - ({{ $content[1] }})
                                            @else
                                                {{ $companyDetail->content }}
                                            @endif
                                        @endif
                                    </td>
                                    <td width="width: 20%" class="d-flex justify-content-end">
                                        @if(companyDetails('maintenance') == 'On')
                                            <a wire:click="off({{ $companyDetail->id }})" data-title="Turn off maintenance" data-toggle="tooltip"
                                                class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                <span wire:loading.remove wire:target="off" class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M7.62302337,5.30262097 C8.08508802,5.000107 8.70490146,5.12944838 9.00741543,5.59151303 C9.3099294,6.05357769 9.18058801,6.67339112 8.71852336,6.97590509 C7.03468892,8.07831239 6,9.95030239 6,12 C6,15.3137085 8.6862915,18 12,18 C15.3137085,18 18,15.3137085 18,12 C18,9.99549229 17.0108275,8.15969002 15.3875704,7.04698597 C14.9320347,6.73472706 14.8158858,6.11230651 15.1281448,5.65677076 C15.4404037,5.20123501 16.0628242,5.08508618 16.51836,5.39734508 C18.6800181,6.87911023 20,9.32886071 20,12 C20,16.418278 16.418278,20 12,20 C7.581722,20 4,16.418278 4,12 C4,9.26852332 5.38056879,6.77075716 7.62302337,5.30262097 Z" fill="#000000" fill-rule="nonzero"/>
                                                        <rect fill="#000000" opacity="0.3" x="11" y="3" width="2" height="10" rx="1"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <span wire:loading wire:target="off" class="spinner spinner-track spinner-primary spinner-sm mr-5" role="status" aria-hidden="true"></span>
                                            </a>
                                        @elseif (!companyDetails('maintenance') || companyDetails('maintenance') == 'Off')
                                            <a wire:click="on({{ $companyDetail ? $companyDetail->id : null }})" data-title="Turn on maintenance" data-toggle="tooltip"
                                                class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1">
                                                <span wire:loading.remove wire:target="on" class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M7.62302337,5.30262097 C8.08508802,5.000107 8.70490146,5.12944838 9.00741543,5.59151303 C9.3099294,6.05357769 9.18058801,6.67339112 8.71852336,6.97590509 C7.03468892,8.07831239 6,9.95030239 6,12 C6,15.3137085 8.6862915,18 12,18 C15.3137085,18 18,15.3137085 18,12 C18,9.99549229 17.0108275,8.15969002 15.3875704,7.04698597 C14.9320347,6.73472706 14.8158858,6.11230651 15.1281448,5.65677076 C15.4404037,5.20123501 16.0628242,5.08508618 16.51836,5.39734508 C18.6800181,6.87911023 20,9.32886071 20,12 C20,16.418278 16.418278,20 12,20 C7.581722,20 4,16.418278 4,12 C4,9.26852332 5.38056879,6.77075716 7.62302337,5.30262097 Z" fill="#000000" fill-rule="nonzero"/>
                                                        <rect fill="#000000" opacity="0.3" x="11" y="3" width="2" height="10" rx="1"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                                <span wire:loading wire:target="on" class="spinner spinner-track spinner-danger spinner-sm mr-5" role="status" aria-hidden="true"></span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-no-wrap" style="width: 30%;">
                                        <span class="text-muted"> Alert Message:</span>
                                    </td>
                                    <td style="width: 50%">
                                        @php 
                                            $type = App\Enums\CompanyDetailType::ALERT_MESSAGE();
                                            $companyDetail = App\Models\CompanyDetail::where('type', $type)->first() 
                                        @endphp
                                        @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $type))
                                            @if(strpos($companyDetail->content, ':') !== false)
                                                @php $content = explode(':', $companyDetail->content) @endphp
                                                {{ $content[0] }} - ({{ $content[1] }})
                                            @else
                                                {{ $companyDetail->content }}
                                            @endif
                                        @endif
                                    </td>
                                    <td width="width: 20%" class="d-flex justify-content-end">
                                        @if($companyDetail)
                                            <a wire:click="$emit('openModal', 'company-details.form', {{ json_encode(['detailType' => 'Company', 'companyDetailType' => $type, 'companyDetailId' => $companyDetail->id]) }})" 
                                                class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                        <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                            </a>
                                            <a wire:click="delete({{ $companyDetail->id }})"
                                                class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1">
                                                <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                            </a>
                                        @else
                                            <a wire:click="$emit('openModal', 'company-details.form', {{ json_encode(['detailType' => 'Company', 'companyDetailType' => $type]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-2">
                                                <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                        <rect x="0" y="0" width="24" height="24"/>
                                                        <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                                                    </g>
                                                </svg><!--end::Svg Icon--></span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td class="whitespace-no-wrap" style="width: 30%;">
                                        <span class="text-muted"> Subscription:</span>
                                    </td>
                                    <td style="width: 50%">
                                        @php 
                                            $type = App\Enums\CompanyDetailType::SUBSCRIPTION();
                                            $companyDetail = App\Models\CompanyDetail::where('type', $type)->first() 
                                        @endphp
                                        @if(($companyDetail && $companyDetail->type) && ($companyDetail->type == $type))
                                            @if(strpos($companyDetail->content, ':') !== false)
                                                @php $content = explode(':', $companyDetail->content) @endphp
                                                {{ $content[0] }} - ({{ $content[1] }})
                                            @else
                                                {{ $companyDetail->content }}
                                            @endif
                                        @endif
                                    </td>
                                    <td width="width: 20%" class="d-flex justify-content-end">
                                        @if(companyDetails('subscription') == 'Deactivated')
                                            <button wire:click="activate({{ $companyDetail->id }})" class="btn btn-sm btn-primary">
                                                <span wire:loading.remove wire:target="activate">ACTIVATE</span>
                                                <div class="d-flex align-items-center">
                                                    <span wire:loading wire:target="activate" class="spinner spinner-track spinner-primary spinner-sm mr-5" role="status" aria-hidden="true"></span>
                                                    <span wire:loading wire:target="activate" class="ml-2">ACTIVATING</span>
                                                </div>
                                            </button>
                                        @elseif (!companyDetails('subscription') || companyDetails('subscription') == 'Activated')
                                            <button wire:click="deactivate({{ $companyDetail ? $companyDetail->id : null }})" class="btn btn-sm btn-danger">
                                                <span wire:loading.remove wire:target="deactivate">DEACTIVATE</span>
                                                <div class="d-flex align-items-center">
                                                    <span wire:loading wire:target="deactivate" class="spinner spinner-track spinner-danger spinner-sm mr-5" role="status" aria-hidden="true"></span>
                                                    <span wire:loading wire:target="deactivate" class="ml-2">DEACTIVATING</span>
                                                </div>
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>