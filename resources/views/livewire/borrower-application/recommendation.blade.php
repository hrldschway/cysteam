<div class="row">
    <div class="col-12">
        <div class="card card-custom mb-8">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Recommendation
                        @if ($viewMode)
                            Message
                        @endif
                    </h3>
                </div>
                @if ($viewMode)
                    <div class="card-toolbar">
                        <a wire:click="editRecommendation" class="btn btn-primary btn">
                            <i class="icon la la-pencil"></i> Edit
                        </a>
                    </div>
                @endif
            </div>

            <div class="card-body">
                @if ($viewMode)
                    <div class="bg-white mb-5">
                        <span class="text-lg">
                            {!! nl2br($recommendationMessage) !!}
                        </span>
                    </div>

                    <div class="bg-white-50 flex justify-end">
                        <span class="flex w-auto rounded-md">
                            <button wire:click="$emit('closeModal')" type="button"
                                class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                Close
                            </button>
                        </span>
                    </div>
                @else
                    <form id="recommendation-form" wire:submit.prevent="saveRecommendation">
                        @csrf

                        <div class="bg-white mb-5">
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    Recommended Amount:
                                </label>

                                <input type="text"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                                    placeholder="Enter recommended amount" wire:model.lazy="recommendationAmount"
                                    autofocus>
                                @error('recommendationAmount')
                                    <span class="text-red-500">
                                        {{ $message }}
                                    </span>
                                @enderror
                                <span class="d-flex d-block text-muted text-xs">
                                    Requested amount: @money($suggestedAmount ?? 0, 'PHP')
                                </span>
                            </div>

                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">
                                    Recommendation Message:
                                </label>

                                <div wire:ignore>
                                    <div class="summernote" id="recommendation-message-textarea-summernote"></div>
                                </div>

                                @error('recommendationMessage')
                                    <span class="text-red-500">
                                        {{ $message }}
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="bg-white-50 flex justify-end">
                            <span class="flex w-auto rounded-md mt-0">
                                <button wire:click="$emit('closeModal')" type="button"
                                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                    Close
                                </button>
                            </span>

                            <span class="flex w-auto rounded-md ml-3">
                                <button type="submit"
                                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                                    Save
                                </button>
                            </span>
                        </div>
                    </form>
                @endif
            </div>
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
            $('#recommendation-message-textarea-summernote').summernote({
                height: 200,
                callbacks: {
                    onChange: function(event) {
                        @this.set('recommendationMessage', $(
                                "#recommendation-message-textarea-summernote")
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
            $('#recommendation-message-textarea-summernote')
                .summernote('editor.pasteHTML', @this.get('recommendationMessage'));
        }
    });
</script>
