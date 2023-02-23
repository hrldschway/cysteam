<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Promissory Note
            </h3>
        </div>
        @if(!$loan->loanPromissoryNote)
            <div class="card-toolbar">
                <a href="{{ route('loans.printNonNegotiablePromisoryNote', $loan->id) }}" target="_blank" class="btn btn-sm btn-primary">
                    Print Default Terms & Conditions
                </a>
            </div>
        @endif
    </div>

    <div class="card-body">
        @if($loan->loanPromissoryNote)
            <span>{!! nl2br($loan->loanPromissoryNote->message) !!}</span>
        @else
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Terms & Conditions:
                </label>

                <div wire:ignore>
                    <div class="summernote" id="promissory-note-terms-textarea-summernote"></div>
                </div>

                @error('loanPromissoryNoteTerms')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        @endif
        
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md w-auto">
                @if($loan->loanPromissoryNote)
                    <button wire:click.prevent="confirmRemovePromissoryNote({{ $loan->loanPromissoryNote->id }})" type="button"
                        class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-red-500 mr-2 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Remove
                    </button>
                    <a href="{{ route('loans.printNonNegotiablePromisoryNote', $loan->id) }}" target="_blank"
                        class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Print
                    </a>
                @else
                    <button wire:click.prevent="savePromissoryNote()" type="button"
                        class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Save
                    </button>
                @endif
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(event) {
        renderRecommendationMessageTextarea();

        window.addEventListener('render-recommendation-message-textarea', function(event) {
            renderRecommendationMessageTextarea();
        });

        function renderRecommendationMessageTextarea() {
            $('#promissory-note-terms-textarea-summernote').summernote({
                height: 200,
                callbacks: {
                    onChange: function(event) {
                        @this.set('loanPromissoryNoteTerms', $(
                                "#promissory-note-terms-textarea-summernote")
                            .summernote("code"))
                    }
                },
                toolbar: [
                    ['style', ['style']],
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['fontname', ['fontname']],
                    ['fontsize', ['fontsize']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']],
                    ['table', ['table']],
                    ['view', ['fullscreen']]
                ],
            });
            $('#promissory-note-terms-textarea-summernote')
                .summernote('editor.pasteHTML', @this.get('loanPromissoryNoteTerms'));
        }
    });
</script>
