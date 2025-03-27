<div>
    <div class="card">
        <div class="card-body">
            <span>{!! nl2br($content) !!}</span>
            <div class="w-100 d-flex justify-content-end mt-8">
                <button wire:click="closeModal()" class="btn btn-sm btn-danger mx-2">
                    Close
                </button>
                <a href="{{ route('printableTemplates.print', [$printableTemplate->id, $loanId]) }}" 
                    class="btn btn-sm btn-primary" target="_blank">
                    Print
                </a>
            </div>
        </div>
    </div>
</div>
