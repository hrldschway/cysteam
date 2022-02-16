<div>
    <div class="card card-custom mb-10">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title">
                <h3 class="card-label">
                    Schedules and DTR
                </h3>
            </div>

            @if ($isToApprove && !$isPayslipItemsApproved)
                <div class="card-toolbar">
                    <a wire:click="approvePaylistItems({{ $payslip->id }})" class="btn btn-primary">
                        <i class="las la-check"></i>APPROVE
                    </a>
                </div>
            @endif
        </div>

        <div>
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isAttachHolidayModal">
                    <x-slot name="title">
                        Attach Holiday
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.attach.holiday')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
            
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="isSetStateModal">
                    <x-slot name="title">
                        Set State
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.set.state')
                    </x-slot>
                </x-jet-dialog-modal>
            </div>
        </div>

        @if ($isPayslipItemsApproved)
            @include('livewire.payroll.payslip_items.approved_payslip_items')
        @else
            @include('livewire.payroll.payslip_items.payslip_items')
        @endif
    </div>
</div>
