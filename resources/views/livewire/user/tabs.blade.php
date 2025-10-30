<div>
    <div class="card card-custom gutter-b">
        <div class="d-flex justify-content-between align-items-center py-5 px-10">
            <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <a wire:click="changeTabDisplay('roles')" 
                        class="nav-link @if ($userTab == 'roles') active @endif 
                            cursor-pointer">Roles</a>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('notifications')" 
                        class="nav-link @if ($userTab == 'notifications') active @endif  
                            cursor-pointer">Notifications</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('devices')" 
                        class="nav-link @if ($userTab == 'devices') active @endif  
                            cursor-pointer">Devices</button>
                </li>
                <li class="nav-item">
                    <a href="/users/{{ $user->id }}?userTab={{ urldecode('upload-image') }}" 
                        class="nav-link @if ($userTab == 'upload-image') active @endif  
                            cursor-pointer">Upload Image</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                @if($userTab == 'roles' && auth()->user()->hasAnyRole(['Super Admin', 'Approver']))
                    <button class="btn btn-sm btn-primary ml-5 whitespace-no-wrap"
                        wire:click="$emit('openModal', 'user.roles.form', {{ json_encode(['userId' => $user->id]) }})">
                        <i class="flaticon-add icon-md"></i> Attach Role
                    </button>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div wire:loading class="col-md-12 my-3">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @switch($userTab)
                    @case('roles')
                        @livewire('user.roles.index', ['userId' => $user->id])
                        @break
                    @case('notifications')
                        @livewire('user.notification', ['userId' => $user->id], key('user-notification-' . $user->id))
                        @break
                    @case('devices')
                        @livewire('user.user-device-index', ['userId' => $user->id], key('user-devices-index-' . $user->id))
                        @break
                    @case('upload-image')
                        @livewire('upload-image.upload-image', ['imageId' => $user->id, 'model' => App\Models\User::class])
                        @break
                @endswitch
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
         $(document).ready(function() {
            renderSourceSelect();
            renderTypeSelect();

            window.addEventListener('wallet-transaction-selects', function() {
                    renderSourceSelect();
                    renderTypeSelect();
                });

            function renderSourceSelect()
            {
                $('#source').select2({
                    placeholder: 'Select source.',
                    width: "100%",
                    // disabled: @this.loanPenalty.id ? true : false,
                });

                
                $('#source').on('change', function (e) {
                    @this.set('selectedSource', e.target.value);
                });
            }

            function renderTypeSelect()
            {
                $('#type').select2({
                    placeholder: 'Select type.',
                    width: "100%"
                });

              
                $('#type').on('change', function (e) {
                    @this.set('selectedType', e.target.value);
                });
            }
         });
    </script>
@endpush
