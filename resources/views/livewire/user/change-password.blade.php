<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Change Password
                </h3>
            </div>
            <div class="card-toolbar">
                <button wire:click="$emit('openModal', 'user.change-password-form', {{ json_encode(['userId' => $user->id]) }})" class="btn btn-primary">
                    Update
                </button>
            </div>
        </div>
    </div>
</div>
