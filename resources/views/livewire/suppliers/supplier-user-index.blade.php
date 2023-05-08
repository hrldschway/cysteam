<div>
    <div class="row justify-content-end mb-2">
        <a wire:click="$emit('openModal', 'suppliers.supplier-user-form', {{ json_encode([$supplierId]) }})"
            class="btn btn-sm btn-primary btn-icon" data-toggle="tooltip" data-title="Attach User">
            <i class="la la-plus"></i>
        </a>
    </div>

    @foreach ($users as $user)
        <div class="row justify-content-between mb-2">
            <a href="{{ route('users.show', $user->id) }}" class="ml-4 mt-2 btn-link">
                {{ $user->email }}
            </a>

            <button wire:click="confirmDetachUser({{ $user }})" class="btn btn-sm btn-danger btn-icon"
                type="submit" data-toggle="tooltip" title='Detach User'>
                <i class="la la-trash"></i>
            </button>
        </div>
    @endforeach
</div>
