<div>
    @if ($hasPayslipItems)
        <div class="d-flex justify-content-end mb-2">
            @if ($saveButtonEnabled)
                <div class="card-toolbar">
                    <div wire:loading.remove wire:target="savePayslip({{ $payslip->id }}, true)">
                        <a wire:click="savePayslip({{ $payslip->id }}, true)" class="btn btn-primary d-flex">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                            </svg>
                            SAVE
                        </a>
                    </div>

                    <div wire:loading.block wire:target="savePayslip({{ $payslip->id }}, true)">
                        <a class="btn btn-primary d-flex" type="button" style="cursor: not-allowed" disable>
                            Saving...
                        </a>
                    </div>
                </div>
            @else
                <div class="card-toolbar">
                    <a class="btn btn-light d-flex" type="button" style="cursor: not-allowed" disable>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-2" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        SAVE
                    </a>
                </div>
            @endif
        </div>
    @endif

    <div class="card card-custom mb-10">
        <div class="card-header d-flex justify-content-between">
            <div class="card-title">
                <h3 class="card-label">
                    Schedules and DTR
                </h3>
            </div>

            <div class="card-toolbar">
                @if (!$payslip->payroll()->select('is_submitted')->pluck('is_submitted')->first() &&
                    $payslip->payslipItems()->whereNull('start_at')->exists())
                    <button class="btn btn-info d-flex mr-2"
                        wire:click="$emit('openModal', 'modal.payslip.add-dtr', {{ json_encode(['payslipId' => $payslip->id]) }})">
                        <i class="icon-xl la la-plus text-white mr-2"></i> Add Date Time Record (DTR)
                    </button>
                @endif

                @if ($payslip->payslipItems()->doesntExist())
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>
                        Create Employee Schedule
                    </x-jet-button>
                @endif
            </div>
        </div>

        <div>
            <div class="card-toolbar">
                <x-jet-dialog-modal wire:model="showModal">
                    <x-slot name="title">
                        Create Employee Schedule
                    </x-slot>

                    <x-slot name="content">
                        @if ($employeeScheduleId)
                            @include('livewire.employee.employee-schedule-edit')
                        @else
                            @include('livewire.employee.employee-schedule-create')
                        @endif
                    </x-slot>
                </x-jet-dialog-modal>

                <x-jet-dialog-modal wire:model="isAttachOvertimeModal">
                    <x-slot name="title">
                        Attach Overtime
                    </x-slot>

                    <x-slot name="content">
                        @include('livewire.payroll.attach.overtime')
                    </x-slot>
                </x-jet-dialog-modal>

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

        @if ($payslip->payroll()->select('is_submitted')->pluck('is_submitted')->first())
            @include('livewire.payroll.payslip_items.approved_payslip_items')
        @else
            @include('livewire.payroll.payslip_items.payslip_items')
        @endif
    </div>
</div>
