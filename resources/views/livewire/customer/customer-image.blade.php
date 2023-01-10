<div class="w-100 d-flex justify-content-center">

    @if($customer->file)
        <div class="d-flex flex-col align-items-center">
            <!--begin:: Borrower Profile Pic Here-->
            <div class="symbol symbol-50 symbol-lg-120 mb-2" style="
                max-height: 120px;
                min-height: 120px;
                max-width: 120px;
                min-width: 120px;
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;">
                <img src="{{ $customer->file->url }}" alt="image">
            </div> 
            <!--begin:: Borrower Profile Pic Here-->

            <a wire:click="confirmDeleteFile({{ $customer->file->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                <i class="flaticon2-cross icon-xs"></i>
                Remove
            </a>
        </div>
    @else
        <div class="d-flex flex-col align-items-center">
            <div class="symbol symbol-50 symbol-lg-120 symbol-primary mb-2">
                <span class="font-size-h1 symbol-label font-weight-boldest">
                    @php
                        $words = explode(" ", $customer->personnel_name);
                        $acronym = "";
        
                        foreach ($words as $w) {
                            $acronym .= $w[0];
                        }
                    @endphp
                    {{ $acronym }}
                </span>
            </div>
        
            @livewire(
                'uploads.upload-care',
                [
                    'fileId' => $customer->id,
                    'fileType' => get_class($customer),
                    'sourceClass' => App\Models\Customer::class,
                    'parentLivewireComponent' => 'customer.customer-image',
                    'parentListener' => 'refresh',
                    'buttonLabel' => 'Upload Image',
                ],
                key('customer-image-' . $customer->id),
            )
        </div>
    @endif
</div>
