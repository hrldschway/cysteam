<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title d-flex justify-content-between">
            <h3 class="card-label">
                Upload Image
            </h3>
        </div>
    </div>
    <div class="card-body">
        <div class="w-100 d-flex justify-content-center">
            @if($image->url)
                <div class="d-flex flex-col align-items-center">
                    <!--begin:: Borrower Profile Pic Here-->
                    <a href="{{ $image->url }}" target="_blank" class="symbol symbol-50 symbol-lg-120 mb-2">
                        <img src="{{ $image->url }}" alt="image" style="
                            max-height: 150px;
                            min-height: 150px;
                            max-width: 150px;
                            min-width: 150px;
                            border: 1px solid #eee;
                            object-fit: cover;">
                    </a> 
                    <!--begin:: Borrower Profile Pic Here-->
        
                    <a wire:click="remove({{ $image->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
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
                        'uploads.upload-url',
                        [
                            'assetId' => $image->id,
                            'sourceClass' => $model,
                            'parentLivewireComponent' => 'assets.upload-image.index',
                            'parentListener' => 'refresh',
                            'buttonLabel' => 'Upload Image',
                        ],
                        key('image-image-' . $image->id),
                    )
                </div>
            @endif
        </div>
    </div>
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
