<div class="card">
    <div class="card-header flex justify-content-between flex-wrap">
        <div class="card-title">
          <h3 class="card-label">
            Pricing
          </h3>
        </div>
  
        <div class="card-toolbar">
        <x-jet-button wire:click="openCreateModal">
            <i class="icon-xl la la-plus text-white mr-2"></i>Create Pricing
        </x-jet-button>

        <x-jet-dialog-modal wire:model="isModal">
            <x-slot name="title">
            {{ $pricingId ? 'Edit' : 'Create' }} Pricing
            </x-slot>

            <x-slot name="content">
            @include('livewire.pricings.create')
            </x-slot>
        </x-jet-dialog-modal>
        </div>
    </div>

    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/Pricing.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Pricing is the discount you created for your customer. You will attach it to the customer and items.
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>