@props([
    'status' => null,
    'fileName' => null,
    'downloadUrl' => null,
    'error' => null,
])

@if ($status)
    <div class="mb-5" data-testid="export-wrapper">
        @if ($status === 'queued')
            <div
                x-data
                x-init="$nextTick(() => $el.focus())"
                tabindex="-1"
                role="status"
                aria-live="polite"
                aria-describedby="export-msg-queued"
                data-testid="export-banner"
                class="rounded-md border border-blue-200 bg-blue-100 text-blue-900 p-4 flex items-start justify-between shadow-sm">
                <div class="flex">
                    <div class="mr-3 text-blue-600"><i class="fas fa-clock fa-lg"></i></div>
                    <div>
                        <div class="font-semibold text-base leading-6 mb-1">Export queued</div>
                        <p id="export-msg-queued" class="text-sm text-blue-800">You'll receive an update once the file is ready.</p>
                    </div>
                </div>
                <button
                    type="button"
                    class="ml-4 text-blue-700 hover:text-blue-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-400 rounded"
                    aria-label="Close this export notification"
                    wire:click="dismissExportStatus">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @elseif ($status === 'success')
            <div
                x-data
                x-init="$nextTick(() => $el.focus())"
                tabindex="-1"
                role="alert"
                aria-live="assertive"
                aria-describedby="export-msg-success"
                data-testid="export-banner"
                class="rounded-md border border-teal-200 bg-teal-100 text-teal-900 p-4 flex flex-col md:flex-row md:items-center md:justify-between shadow-sm">
                <div class="flex">
                    <div class="mr-3 text-teal-600"><i class="fas fa-check-circle fa-lg"></i></div>
                    <div>
                        <div class="font-semibold text-base leading-6 mb-1">Export ready</div>
                        <div id="export-msg-success" class="text-sm text-teal-800 mb-3 md:mb-0 flex items-center space-x-2">
                            <span title="{{ $fileName }}" class="max-w-xs sm:max-w-md truncate">{{ $fileName ?? 'File' }}</span>
                            <span class="hidden sm:inline">is ready for download.</span>
                        </div>
                        @if ($downloadUrl)
                            @php
                                $ttlMinutes = max((int) config('export.signed_url_ttl', 10), 1);
                            @endphp
                            <a
                                href="{{ $downloadUrl }}"
                                class="inline-flex items-center rounded-md bg-teal-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-teal-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500"
                                download
                                title="Link expires in {{ $ttlMinutes }} minute{{ $ttlMinutes === 1 ? '' : 's' }}"
                                aria-describedby="export-ttl"
                                data-testid="export-download">
                                <i class="fas fa-download mr-2"></i> Download
                            </a>
                            <p id="export-ttl" class="mt-2 text-xs text-teal-800">
                                Download link expires in {{ $ttlMinutes }} minute{{ $ttlMinutes === 1 ? '' : 's' }}.
                            </p>
                        @endif
                    </div>
                </div>
                <button
                    type="button"
                    class="mt-3 md:mt-0 md:ml-4 text-teal-700 hover:text-teal-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-400 rounded"
                    aria-label="Close this export notification"
                    wire:click="dismissExportStatus">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @elseif ($status === 'failed')
            <div
                x-data="{ open: false }"
                x-init="$nextTick(() => $el.focus())"
                tabindex="-1"
                role="alert"
                aria-live="assertive"
                aria-describedby="export-msg-failed"
                data-testid="export-banner"
                class="rounded-md border border-red-200 bg-red-100 text-red-900 p-4 shadow-sm">
                <div class="flex justify-between">
                    <div class="flex">
                        <div class="mr-3 text-red-600"><i class="fas fa-exclamation-triangle fa-lg"></i></div>
                        <div>
                            <div class="font-semibold text-base leading-6 mb-1">Export failed</div>
                            <p id="export-msg-failed" class="text-sm">Please try again. If the problem persists, contact support.</p>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="ml-4 text-red-700 hover:text-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-400 rounded"
                        aria-label="Close this export notification"
                        wire:click="dismissExportStatus">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                @if ($error)
                    <div class="mt-3">
                        <button
                            type="button"
                            class="text-sm font-medium text-red-700 hover:text-red-900 focus:outline-none focus:underline"
                            @click="open = !open"
                            :aria-expanded="open.toString()"
                            aria-controls="export-error-details"
                            data-testid="export-toggle-error">
                            <span x-show="!open">Show details</span>
                            <span x-show="open">Hide details</span>
                        </button>
                        <div x-show="open" x-transition id="export-error-details" class="mt-2">
                            <pre class="bg-white border border-red-200 rounded p-3 mb-0 text-xs max-h-44 overflow-auto whitespace-pre-wrap" data-testid="export-error">{{ $error }}</pre>
                        </div>
                    </div>
                @endif
            </div>
        @endif
    </div>
@endif
