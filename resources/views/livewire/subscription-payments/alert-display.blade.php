<div class="alert-container">
    @if($isDisplaySuccessAlert)
        <div class="alert-display bg-light-success" style="margin-bottom: 10px;">
            <div class="d-flex">
                <span class="svg-icon svg-icon-success svg-icon-2x mt-1"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Warning-2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <rect x="0" y="0" width="24" height="24"/>
                        <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                        <path d="M16.7689447,7.81768175 C17.1457787,7.41393107 17.7785676,7.39211077 18.1823183,7.76894473 C18.5860689,8.1457787 18.6078892,8.77856757 18.2310553,9.18231825 L11.2310553,16.6823183 C10.8654446,17.0740439 10.2560456,17.107974 9.84920863,16.7592566 L6.34920863,13.7592566 C5.92988278,13.3998345 5.88132125,12.7685345 6.2407434,12.3492086 C6.60016555,11.9298828 7.23146553,11.8813212 7.65079137,12.2407434 L10.4229928,14.616916 L16.7689447,7.81768175 Z" fill="#000000" fill-rule="nonzero"/>
                    </g>
                </svg><!--end::Svg Icon--></span>
                <div class="d-flex flex-col ml-2 mt-1">
                    <span class="text-success text-xl font-weight-bolder">Subscription Renewed</span>
                    <span class="mb-2">
                        We are pleased to inform you that your CYSTEAM subscription has been successfully renewed.
                    </span>
                    <span>
                        Thank you for your continued support.
                    </span>
                </div>
            </div>
            <div class="mt-2">
                <i wire:click="closeSuccessPaymentAlert" wire:loading.remove class="la la-close text-success cursor-pointer"></i>
                <span wire:loading wire:target="closeSuccessPaymentAlert" style="margin-bottom: 5px"
                    class="spinner spinner-track spinner-success spinner-sm mr-5" role="status" aria-hidden="true"></span>
            </div>
        </div>
    @endif

    @if($isDisplayRejectedAlert)
        <div class="alert-display bg-light-danger" style="margin-bottom: 10px;">
            <div class="d-flex">
                <span class="svg-icon svg-icon-danger svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Warning-2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <rect x="0" y="0" width="24" height="24"/>
                        <path d="M11.1669899,4.49941818 L2.82535718,19.5143571 C2.557144,19.9971408 2.7310878,20.6059441 3.21387153,20.8741573 C3.36242953,20.9566895 3.52957021,21 3.69951446,21 L21.2169432,21 C21.7692279,21 22.2169432,20.5522847 22.2169432,20 C22.2169432,19.8159952 22.1661743,19.6355579 22.070225,19.47855 L12.894429,4.4636111 C12.6064401,3.99235656 11.9909517,3.84379039 11.5196972,4.13177928 C11.3723594,4.22181902 11.2508468,4.34847583 11.1669899,4.49941818 Z" fill="#000000" opacity="0.3"/>
                        <rect fill="#000000" x="11" y="9" width="2" height="7" rx="1"/>
                        <rect fill="#000000" x="11" y="17" width="2" height="2" rx="1"/>
                    </g>
                </svg><!--end::Svg Icon--></span>
                <div class="d-flex flex-col ml-2 mt-1">
                    <span class="text-danger text-xl font-weight-bolder">Payment Rejected</span>
                    <span>
                        Please review your payment and ensure it's sufficient. If the photo or screenshot 
                        of your receipt is unclear, please upload a higher-quality image. If you need to 
                        fix your payment,
                        <a href="{{ route('subscriptionPayments.show', $subscriptionPayment->id) }}" class="click-link text-primary">
                            click here<span class="text-dark-75">.</span>
                        </a>
                    </span>
                </div>
            </div>
            <div class="mt-2">
                <i wire:click="closeRejectedAlert" wire:loading.remove class="la la-close text-danger cursor-pointer"></i>
                <span wire:loading wire:target="closeRejectedAlert" style="margin-bottom: 5px"
                    class="spinner spinner-track spinner-danger spinner-sm mr-5" role="status" aria-hidden="true"></span>
            </div>
        </div>
    @endif

    @if($isDisplaySubscriptionAlert)
        <div class="alert-display bg-light-warning">
            <div class="d-flex">
                <span class="svg-icon svg-icon-warning svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Warning-2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <rect x="0" y="0" width="24" height="24"/>
                        <path d="M11.1669899,4.49941818 L2.82535718,19.5143571 C2.557144,19.9971408 2.7310878,20.6059441 3.21387153,20.8741573 C3.36242953,20.9566895 3.52957021,21 3.69951446,21 L21.2169432,21 C21.7692279,21 22.2169432,20.5522847 22.2169432,20 C22.2169432,19.8159952 22.1661743,19.6355579 22.070225,19.47855 L12.894429,4.4636111 C12.6064401,3.99235656 11.9909517,3.84379039 11.5196972,4.13177928 C11.3723594,4.22181902 11.2508468,4.34847583 11.1669899,4.49941818 Z" fill="#000000" opacity="0.3"/>
                        <rect fill="#000000" x="11" y="9" width="2" height="7" rx="1"/>
                        <rect fill="#000000" x="11" y="17" width="2" height="2" rx="1"/>
                    </g>
                </svg><!--end::Svg Icon--></span>
                <div class="d-flex flex-col ml-2 mt-1">
                    <span class="text-warning text-xl font-weight-bolder">Subscription Renewal</span>
                    <span>
                        Please provide proof of payment within 15 days. You can do so by 
                        uploading a screenshot or photo of your receipt
                        <a href="{{ route('subscriptionPayments.show', $subscriptionPayment->id) }}" class="click-link">
                            here<span class="text-dark-75">.</span>
                        </a>
                    </span>
                </div>
            </div>
            <div class="mt-2">
                <i wire:click="close" wire:loading.remove class="la la-close text-warning cursor-pointer"></i>
                <span wire:loading wire:target="close" style="margin-bottom: 5px"
                    class="spinner spinner-track spinner-warning spinner-sm mr-5" role="status" aria-hidden="true"></span>
            </div>
        </div>
    @endif
</div>

<style>
    .alert-container {
        top: 10px;
        right: 10px;
        position: fixed;
        z-index: 9999;
        width: 300px;
        display: flex;
        flex-direction: column;
    }

    .alert-display {
        display: flex;
        padding: 15px;
        box-shadow: rgba(0, 0, 0, 0.1) 0px 4px 12px;
    }

    .close-btn {
        top: 10px;
        right: 10px;
        position: absolute;
    }

    .click-link:hover {
        text-decoration: underline !important;
    }
</style>
