<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $post->id ? 'Update' : 'Create' }} 
                Post
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Title</label>

            <input wire:model.lazy="post.title" type="text" placeholder="Enter title"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('post.title') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Charge Type</label>
            <div wire:ignore>
                <select wire:model.lazy="post.type" id="post-type" class="form-control searchable-select">
                    @foreach ($postTypes as $postType)
                        <option value=""></option>
                        <option value="{{ $postType }}">
                            {{ ucwords($postType) }}
                        </option>
                    @endforeach
                </select>
            </div>
            @error('loanPenalty.charge_type')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Content
            </label>

            <div wire:ignore>
                <div class="summernote" id="content-textarea-summernote"></div>
            </div>

            @error('post.content')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        {{-- <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Content</label>
            <textarea wire:model.lazy="post.content" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter content"></textarea>
            @error('post.content') <span class="text-red-500">{{ $message }}</span>@enderror
        </div> --}}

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
    $(document).ready(function() {
        renderPostTypes();
        renderContentTextArea();
    });

    window.addEventListener('render-content-textarea', function(event) {
        renderContentTextArea();
    });

    function renderContentTextArea() {
        $('#content-textarea-summernote').summernote({
            height: 200,
            callbacks: {
                onChange: function(event) {
                    @this.set('post.content', $(
                            "#content-textarea-summernote")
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
        $('#content-textarea-summernote')
            .summernote('editor.pasteHTML', @this.get('post.content'));
    }

    function renderPostTypes() {
        $('#post-type').select2({
            placeholder: 'Select a post type.',
            width: "100%",
        });

        let selected = $("<option selected='selected'></option>")
            .val(@this.post.type)
            .text("{{ Str::upper($post->type) }}");
        $("#post-type").append(selected).trigger('change');

        $('#post-type').on('change', function(e) {
            @this.set('post.type', e.target.value);
        });
    }
</script>

