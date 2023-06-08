<div class="w-100 d-flex justify-content-center">

    @if($image->file)
        <div class="d-flex flex-col align-items-center">
            <!--begin:: Borrower Profile Pic Here-->
            <a href="{{ $image->file->url }}" target="_blank" class="symbol symbol-50 symbol-lg-120 mb-2">
                <img src="{{ $image->file->url }}" alt="image" style="
                    max-height: 150px;
                    min-height: 150px;
                    max-width: 150px;
                    min-width: 150px;
                    border: 1px solid #eee;
                    object-fit: cover;">
            </a> 
            <!--begin:: Borrower Profile Pic Here-->

            <a wire:click="confirmDeleteFile({{ $image->file->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                <i class="flaticon2-cross icon-xs"></i>
                Remove
            </a>
        </div>
    @else
        <div class="d-flex flex-col align-items-center">
            <div class="symbol symbol-50 symbol-lg-120 symbol-primary mb-2">
                <span class="font-size-h1 symbol-label font-weight-boldest">
                    {{ getNameInitials($imageName) }}
                </span>
            </div>
        
            @livewire(
                'uploads.upload-care',
                [
                    'fileId' => $image->id,
                    'fileType' => get_class($image),
                    'sourceClass' => $model,
                    'parentLivewireComponent' => 'upload-image.upload-image',
                    'parentListener' => 'refresh',
                    'buttonLabel' => 'Upload Image',
                ],
                key('image-image-' . $image->id),
            )
        </div>
    @endif
</div>

<script>
    $(document).ready(function() {
        window.addEventListener('upload-care-init', function() {
            uploadcare.initialize().forEach(widget => {
                widget.inputElement.nextSibling.querySelector(".uploadcare--widget__button_type_open").innerHTML =
                    widget.inputElement.getAttribute("data-btn-text");

                widget.onUploadComplete(fileInfo => {
                    @this.uploadFileInfo(fileInfo);
                    widget.value(null);
                });
            });
        });
    });
</script>
