<div class="w-full">
    @if ($uploadCarePublicKey)
        <input type="hidden" role="uploadcare-uploader" data-public-key="{{ $uploadCarePublicKey }}"
            data-tabs="file camera url facebook gdrive gphotos" />
    @else
        <span class="label label-primary label-inline font-weight-lighter my-2">
            Uploading is disabled. Please configure upload care.
        </span>
    @endif
</div>

<script src="https://ucarecdn.com/libs/widget/3.x/uploadcare.lang.en.min.js"></script>
<script>
    const widget = uploadcare.Widget("[role=uploadcare-uploader]");
    widget.onUploadComplete(fileInfo => {
        @this.uploadFileInfo(fileInfo);
        widget.value(null);
    });
</script>
