<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $printableTemplate->id ? 'Update' : 'Create' }} 
                Printable Template
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Name</label>
    
                <input wire:model.lazy="printableTemplate.name" type="text" placeholder="Enter name"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                @error('printableTemplate.name') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-6 mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Description</label>
    
                <input wire:model.lazy="printableTemplate.description" type="text" placeholder="Enter description"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
    
                @error('printableTemplate.description') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
            <div class="col-md-6 mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Paper Size</label>
                <div wire:ignore>
                    <select wire:model.lazy="printableTemplate.paper_size" id="paper-size-select" class="form-control searchable-select">
                        <option value=""></option>
                        @foreach ($papersizes as $papersize)
                            <option value="{{ $papersize }}">
                                {{ ucwords($papersize) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('printableTemplate.paper_size')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6 mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Orientation</label>
                <div wire:ignore>
                    <select wire:model.lazy="printableTemplate.orientation" id="orientation-select" class="form-control searchable-select">
                        <option value=""></option>
                        @foreach ($orientations as $orientation)
                            <option value="{{ $orientation }}">
                                {{ ucwords($orientation) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                @error('printableTemplate.orientation')
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-12">
                <div class="mb-4">
                    <div class="d-flex align-items-end justify-content-between">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Terms & Conditions:
                        </label>
                        <button wire:click="$emit('openVariableModal')" type="button"
                            class="btn btn-sm btn-clean mb-2">
                            View Variables
                        </button>
                    </div>
    
                    <div wire:ignore>
                        <div class="summernote" id="promissory-note-terms-textarea-summernote"></div>
                    </div>
    
                    @error('printableTemplate.content')
                        <span class="text-red-500">
                            {{ $message }}
                        </span>
                    @enderror
                </div>
            </div>
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(event) {
        renderPaperSizesSelect();
        renderOrientationSelect();
        renderRecommendationMessageTextarea();

        window.addEventListener('render-recommendation-message-textarea', function(event) {
            renderRecommendationMessageTextarea();
        });

        function renderPaperSizesSelect() {
            $('#paper-size-select').select2({
                placeholder: 'Select paper size.',
                width: "100%",
            });
            
            let selected = $("<option selected='selected'></option>")
                .val(@this.printableTemplate.paper_size)
                .text("{{ Str::upper($printableTemplate->paper_size) }}");
            $("#paper-size-select").append(selected).trigger('change');

            $('#paper-size-select').on('change', function(e) {
                @this.set('printableTemplate.paper_size', e.target.value);
            });
        }

        function renderOrientationSelect() {
            $('#orientation-select').select2({
                placeholder: 'Select orientation.',
                width: "100%",
            });

            let selected = $("<option selected='selected'></option>")
                .val(@this.printableTemplate.orientation)
                .text("{{ Str::upper($printableTemplate->orientation) }}");
            $("#orientation-select").append(selected).trigger('change');

            $('#orientation-select').on('change', function(e) {
                @this.set('printableTemplate.orientation', e.target.value);
            });
        }

        function renderRecommendationMessageTextarea() {
            $('#promissory-note-terms-textarea-summernote').summernote({
                height: 250,
                callbacks: {
                    onChange: function(event) {
                        @this.set('printableTemplate.content', $(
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
                .summernote('editor.pasteHTML', @this.get('printableTemplate.content'));
        }
    });
</script>
