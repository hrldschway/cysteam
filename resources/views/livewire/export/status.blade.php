<div>
    <x-export.status :status="$status" :file-name="$fileName" :download-url="$downloadUrl" :error="$error" />
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            window.addEventListener('dismiss-export', function () {
                @this.call('dismiss');
            });
        });
    </script>
    @push('scripts')
    <script>
        // Allow close buttons to dismiss this isolated component without touching parent
        document.querySelectorAll('[wire\\:click="dismissExportStatus"]').forEach(function(btn){
            btn.addEventListener('click', function(){
                window.dispatchEvent(new Event('dismiss-export'));
            });
        });
    </script>
    @endpush
</div>
