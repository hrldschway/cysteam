<div>
    @if($displayAlert != 'hide')
        <div class="bg-danger py-1 px-3 top-0 right-0 left-0 position-fixed d-flex justify-content-between align-items-center" style="z-index: 99999">
            <i class="flaticon-danger icon-sm text-white"></i>
            <span class="text-xs text-white">{{ companyDetails('alert_message') }}</span>
            <i wire:click="close" class="la la-close icon-sm text-white cursor-pointer"></i>
        </div>
    @endif
</div>
