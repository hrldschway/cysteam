@if ($exportStatus)
    <style>
        .export-alert {
            border: 0;
            border-radius: .65rem;
            padding: 1.25rem 1.5rem;
            position: relative;
        }

        .export-alert.export-queued {
            background: #f5f8fa;
            color: #1a202c;
        }

        .export-alert.export-success {
            background: #e6fffa;
            color: #044a42;
        }

        .export-alert.export-failed {
            background: #fff5f5;
            color: #742a2a;
        }

        .export-alert .heading {
            font-weight: 600;
            font-size: 1rem;
        }

        .export-alert .close {
            position: absolute;
            top: .65rem;
            right: .85rem;
            opacity: .6;
        }

        .export-alert .close:hover {
            opacity: 1;
        }

        .export-alert a.btn-download {
            background: #0bb783;
            border-color: #0bb783;
            color: #fff;
        }

        .export-alert a.btn-download:hover {
            background: #099b6c;
            color: #fff;
        }
    </style>
    <div class="mb-5">
        @if ($exportStatus === 'queued')
            <div class="export-alert export-queued d-flex justify-content-between align-items-start mb-0" role="alert">
                <div class="d-flex">
                    <div class="mr-3 text-muted"><i class="fas fa-clock fa-lg"></i></div>
                    <div>
                        <div class="heading mb-1">Export Queued</div>
                        <div class="small text-muted">You'll receive an update once the file is ready.</div>
                    </div>
                </div>
                <button type="button" class="close" aria-label="Close" wire:click="dismissExportStatus"><span
                        aria-hidden="true">&times;</span></button>
            </div>
        @elseif ($exportStatus === 'success')
            <div class="export-alert export-success d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-0"
                role="alert">
                <div class="d-flex">
                    <div class="mr-3 text-success"><i class="fas fa-check-circle fa-lg"></i></div>
                    <div>
                        <div class="heading mb-1">Export Ready!</div>
                        <div class="small mb-3 mb-md-2">{{ $exportFileName ?? 'File' }} is ready for download.</div>
                        @if ($exportDownloadUrl)
                            <a href="{{ $exportDownloadUrl }}" class="btn btn-download btn-sm" download>
                                <i class="fas fa-download"></i> Download
                            </a>
                        @endif
                    </div>
                </div>
                <button type="button" class="close mt-3 mt-md-0" aria-label="Close"
                    wire:click="dismissExportStatus"><span aria-hidden="true">&times;</span></button>
            </div>
        @elseif ($exportStatus === 'failed')
            <div class="export-alert export-failed mb-0" role="alert">
                <button type="button" class="close" aria-label="Close" wire:click="dismissExportStatus"><span
                        aria-hidden="true">&times;</span></button>
                <div class="d-flex mb-2">
                    <div class="mr-3 text-danger"><i class="fas fa-exclamation-triangle fa-lg"></i></div>
                    <div>
                        <div class="heading mb-1">Export Failed</div>
                        <div class="small">Please try again. If the problem persists contact support.</div>
                    </div>
                </div>
                @if ($exportError)
                    <pre class="bg-white border rounded p-3 mb-0 small" style="max-height:180px; overflow:auto; white-space:pre-wrap;">{{ $exportError }}</pre>
                @endif
            </div>
        @endif
    </div>
@endif
