<div class="w-full">
    @if ($uploadCarePublicKey)
        <div wire:ignore>
            <input type="hidden" role="uploadcare-uploader" data-public-key="{{ $uploadCarePublicKey }}"
                data-tabs="file camera url facebook gdrive gphotos" data-btn-text="{{ $buttonLabel }}" />
        </div>
    @else
        <span class="label label-primary label-inline font-weight-lighter my-2">
            Uploading is disabled. Please configure upload care.
        </span>
    @endif
</div>

<script src="https://ucarecdn.com/libs/widget/3.x/uploadcare.lang.en.min.js"></script>
<script>
    uploadcare.initialize().forEach(widget => {
        widget.inputElement.nextSibling.querySelector(".uploadcare--widget__button_type_open").innerHTML =
            widget.inputElement.getAttribute("data-btn-text");

        widget.onUploadComplete(fileInfo => {
            @this.uploadFileInfo(fileInfo);
            widget.value(null);
        });
    });
</script>
 