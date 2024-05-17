<div>
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <div class="w-100 d-flex">
                <div class="flex-shrink-0 mr-7">
                    @if($user->file)
                        <div class="d-flex flex-col">
                            <a href="{{ $user->file->url }}" class="symbol symbol-50 symbol-md-120" target="_blank">
                                <img src="{{ $user->file->url }}" alt="image" style="
                                    max-height: 120px;
                                    min-height: 120px;
                                    max-width: 120px;
                                    min-width: 120px;
                                    object-fit: cover;">
                            </a>
                        </div>
                    @else
                        <div class="symbol symbol-50 symbol-lg-120 symbol-light-primary">
                            <span class="font-size-h3 symbol-label font-weight-boldest">{{ getNameInitials($user->name) }}</span>
                        </div>
                    @endif
                </div>
                <div class="w-100 flex-grow-1">
                    <div class="w-100 d-flex align-items-center justify-content-between flex-wrap mt-2">
                        <div class="w-100 mr-3 mb-5">
                            <div class="w-100 d-flex flex-col line-height-md">
                                <div class="w-100 d-flex justify-content-between align-items-center">
                                    <div class="d-flex flex-col line-height-md">
                                        <div class="d-flex align-items-center">
                                            <span class="d-flex align-items-center text-dark font-size-h5 font-weight-bold mr-3">
                                                {{ $user->name }}
                                            </span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <span class="text-dark-50 text-sm font-weight-bold">
                                                {{ $user->email }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        @if(auth()->user()->hasAnyRole(['Super Admin']))
                                            <button wire:click="$emit('openModal', 'user.superadmin-reset-password', {{ json_encode(['userId' => $user->id]) }})" class="btn btn-sm btn-light-primary">
                                                Super Admin Reset Password
                                            </button>
                                        @endif
                                        @if($user->id == auth()->user()->id && !auth()->user()->hasRole('Super Admin'))
                                            <i wire:click="$emit('openModal', 'user.change-password-form', {{ json_encode(['userId' => $user->id]) }})" 
                                                class="fas fa-key text-success icon-md cursor-pointer"
                                                data-title="Change password" data-toggle="tooltip"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-col flex-wrap">
                            @if(auth()->user()->hasAnyRole(['Super Admin']))
                                <div class="d-flex align-items-center flex-lg-fill mb-3">
                                    <span class="mr-2">
                                        <label class="checkbox checkbox-square">
                                            <input wire:model="user.allow_multiple_device" type="checkbox" name="Checkboxes13_1">
                                            <span class="mr-2"></span>
                                        </label>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Allow Multiple Devices</span>
                                    </div>
                                </div>
                            @endif
                            @if(auth()->user()->hasAnyRole(['Super Admin']))
                                <div class="d-flex align-items-center flex-lg-fill mb-3">
                                    <span class="mr-2">
                                        <label class="checkbox checkbox-square">
                                            <input wire:model="user.use_cost_of_sales" type="checkbox" name="Checkboxes13_1">
                                            <span class="mr-2"></span>
                                        </label>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Use Cost of Sales</span>
                                    </div>
                                </div>
                            @endif
                            @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']) && $user->id != auth()->user()->id)
                                <div class="d-flex align-items-center flex-lg-fill mb-3">
                                    <span class="mr-2">
                                        <label class="checkbox checkbox-square">
                                            <input wire:model="user.is_suspended" type="checkbox" name="Checkboxes13_1">
                                            <span class="mr-2"></span>
                                        </label>
                                    </span>
                                    <div class="d-flex flex-column text-dark-75">
                                        <span class="font-weight-bolder font-size-sm">Suspended</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('user.tabs', ['userId' => $user->id])
</div>