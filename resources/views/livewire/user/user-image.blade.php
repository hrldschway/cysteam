<div class="w-100 d-flex justify-content-center">

    @if($user->file)
        <div class="d-flex flex-col align-items-center">
            <div>
                <img src="{{ $user->file->url }}" alt="image" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">
            </div> 

            <a wire:click="confirmDeleteFile({{ $user->file->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                <i class="flaticon2-cross icon-xs"></i>
                Remove
            </a>
        </div>
    @else
        <div class="d-flex flex-col align-items-center">
            <div>
                <img src="{{ asset('images/avatar.jpg') }}"
                    class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">
            </div>
            
            <div class="d-flex align-items-center">
                @livewire(
                    'uploads.upload-care',
                    [
                        'fileId' => $user->id,
                        'fileType' => get_class($user),
                        'sourceClass' => App\Models\User::class,
                        'parentLivewireComponent' => 'user.user-image',
                        'parentListener' => 'refresh',
                        'buttonLabel' => 'Upload Image',
                    ],
                    key('user-image-' . $user->id),
                )
            </div>
        </div>
    @endif
</div>