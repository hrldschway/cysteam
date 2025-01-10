<div>
    @if($displayAlert != 'hide')
        <div class="bg-danger py-1 px-3 top-0 right-0 left-0 position-fixed d-flex justify-content-between flex-nowrap align-items-center expanding-animation" style="z-index: 99999">
            <span class="svg-icon svg-icon-white svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Warning-2.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <rect x="0" y="0" width="24" height="24"/>
                    <path d="M11.1669899,4.49941818 L2.82535718,19.5143571 C2.557144,19.9971408 2.7310878,20.6059441 3.21387153,20.8741573 C3.36242953,20.9566895 3.52957021,21 3.69951446,21 L21.2169432,21 C21.7692279,21 22.2169432,20.5522847 22.2169432,20 C22.2169432,19.8159952 22.1661743,19.6355579 22.070225,19.47855 L12.894429,4.4636111 C12.6064401,3.99235656 11.9909517,3.84379039 11.5196972,4.13177928 C11.3723594,4.22181902 11.2508468,4.34847583 11.1669899,4.49941818 Z" fill="#000000" opacity="0.3"/>
                    <rect fill="#000000" x="11" y="9" width="2" height="7" rx="1"/>
                    <rect fill="#000000" x="11" y="17" width="2" height="2" rx="1"/>
                </g>
            </svg><!--end::Svg Icon--></span>
            <span class="text-sm text-white whitespace-no-wrap text-truncate">{{ companyDetails('alert_message') }}</span>
            <span  wire:loading wire:target="close" class="svg-icon svg-icon-white svg-icon-md cursor-pointer spinning"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Close.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)" fill="#000000">
                        <rect x="0" y="7" width="16" height="2" rx="1"/>
                        <rect opacity="0.3" transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000) " x="0" y="7" width="16" height="2" rx="1"/>
                    </g>
                </g>
            </svg><!--end::Svg Icon--></span>
            <span wire:click.prevent="close" wire:loading.remove wire:target="close" class="svg-icon svg-icon-white svg-icon-md cursor-pointer close-alert-btn"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Close.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                    <g transform="translate(12.000000, 12.000000) rotate(-45.000000) translate(-12.000000, -12.000000) translate(4.000000, 4.000000)" fill="#000000">
                        <rect x="0" y="7" width="16" height="2" rx="1"/>
                        <rect opacity="0.3" transform="translate(8.000000, 8.000000) rotate(-270.000000) translate(-8.000000, -8.000000) " x="0" y="7" width="16" height="2" rx="1"/>
                    </g>
                </g>
            </svg><!--end::Svg Icon--></span>
        </div>
    @endif
</div>

<style>
    .expanding-animation {
        width: 0;
        animation: expand-animation 2s ease-in-out forwards;
    }

    .close-alert-btn {
        animation: rotate-back 0.6s ease-in-out;
        transform: rotate(0deg);
    }

    .close-alert-btn:hover {
        animation: rotate-center 0.6s ease-in-out;
        transform: rotate(360deg);
    }

    .spinning {
        animation: rotate-center 0.2s infinite linear;
    }

    @keyframes rotate-center {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes rotate-back {
        from { transform: rotate(360deg); }
        to { transform: rotate(0deg); }
    }
    @keyframes expand-animation {
        from {
            width: 0; 
        }

        to { 
            width: 100%; 
        }
    }
</style>
