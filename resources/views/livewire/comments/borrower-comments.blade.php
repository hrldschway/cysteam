<div>
    <div class="card card-custom shadow-none gutter-b">
        <div class="card-body p-0">
            <div class="d-flex flex-col">
                @foreach ($comments as $comment)
                    @php
                        $user = App\Models\User::find($comment->user_id);
                    @endphp 
                    @if (Str::contains($comment->comment, 'ucarecdn.com'))
                        <div class="d-flex flex-col p-5" style="border-bottom: 1px solid #eee">
                            <div class="d-flex align-items-start justify-content-between">
                                <div class="d-flex align-items-center mb-3">
                                    @if($user->file)
                                        <div class="symbol symbol-circle symbol-50 mr-3" 
                                            style="
                                                min-width: 50px; 
                                                max-width: 50px; 
                                                min-height: 50px; 
                                                max-height: 50px; 
                                                background-size: cover; 
                                                background-position: center; 
                                                background-repeat: no-repeat;
                                                background-image: url('{{ $user->file->url }}')">
                                        </div>
                                    @else
                                        <div class="symbol symbol-circle mr-3 symbol-50 symbol-light-success">
                                            <div class="symbol-label text-md">
                                                {{ getNameInitials($user->name) }}
                                            </div>
                                        </div>
                                    @endif
                                    <div class="d-flex flex-col">
                                        <a href="{{ route('users.show', $user->id) }}">
                                            <span class="text-dark-75 text-hover-primary font-size-lg font-weight-bolder">
                                                {{ $user->name }}
                                            </span>
                                        </a>
                                        <span class="text-muted font-weight-normal flex-grow-1 font-size-sm">{{ $comment->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                @if ($comment->user_id == auth()->user()->id)
                                    <div>
                                        <span wire:click="remove({{ $comment->id }})" wire:loading.remove wire:target="remove({{ $comment->id }})" 
                                            title="Remove comment" data-toggle="tooltip"
                                            class="svg-icon svg-icon-muted svg-icon-2x cursor-pointer"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Minus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                <rect fill="#000000" x="6" y="11" width="12" height="2" rx="1"/>
                                            </g>
                                        </svg><!--end::Svg Icon--></span>
                                        <span wire:loading wire:target="remove({{ $comment->id }})" class="spinner spinner-track spinner-muted spinner-md mt-2 mr-7" role="status" aria-hidden="true"></span>
                                    </div>
                                @endif
                            </div>   
                            <a href="{{ $comment->comment }}" target="_blank">
                                <img src="{{ $comment->comment }}" class="img-fluid" alt="Proof of payment">
                            </a>
                        </div>
                    @else
                        <div class="d-flex p-5" style="border-bottom: 1px solid #eee">
                            @if($user->file)
                                <div class="symbol symbol-circle symbol-50 mr-3" 
                                    style="
                                        min-width: 50px; 
                                        max-width: 50px; 
                                        min-height: 50px; 
                                        max-height: 50px; 
                                        background-size: cover; 
                                        background-position: center; 
                                        background-repeat: no-repeat;
                                        background-image: url('{{ $user->file->url }}')">
                                </div>
                            @else
                                <div class="symbol symbol-circle mr-3 symbol-50 symbol-light-success">
                                    <div class="symbol-label text-md">
                                        {{ getNameInitials($user->name) }}
                                    </div>
                                </div>
                            @endif
                            <div class="d-flex flex-column flex-row-fluid">
                                <div class="d-flex align-items-center flex-wrap">
                                    <a href="{{ route('users.show', $user->id) }}" class="text-dark-75 text-hover-primary font-size-lg font-weight-bolder">
                                        {{ $user->name }}
                                    </a>
                                    <span class="text-muted mx-2">&#x25CF;</span>
                                    <span class="text-muted font-weight-normal flex-grow-1 font-size-sm">{{ $comment->created_at->diffForHumans() }}</span>
                                    @if ($comment->user_id == auth()->user()->id)
                                        <div>
                                            <span wire:click="remove({{ $comment->id }})" wire:loading.remove wire:target="remove({{ $comment->id }})" 
                                                title="Remove comment" data-toggle="tooltip"
                                                class="svg-icon svg-icon-muted svg-icon-2x cursor-pointer"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Minus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                    <rect x="0" y="0" width="24" height="24"/>
                                                    <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                    <rect fill="#000000" x="6" y="11" width="12" height="2" rx="1"/>
                                                </g>
                                            </svg><!--end::Svg Icon--></span>
                                            <span wire:loading wire:target="remove({{ $comment->id }})" class="spinner spinner-track spinner-muted spinner-md mt-2 mr-7" role="status" aria-hidden="true"></span>
                                        </div>
                                    @endif
                                </div>
                                <span class="text-dark-75 font-size-sm font-weight-normal">
                                    {!! nl2br($comment->comment) !!}
                                </span>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
            <ul class="nav nav-tabs nav-tabs-line nav-bold mt-5">
                <li class="nav-item">
                    <a wire:click="changeTab('textarea')" 
                        class="nav-link @if ($commentTab == 'textarea') active @endif pt-0" data-toggle="tab" 
                        href="#kt_tab_pane_1">
                        Textarea
                    </a>
                </li>
                <li class="nav-item">
                    <a wire:click="changeTab('summernote')" 
                        class="nav-link @if ($commentTab == 'summernote') active @endif pt-0" data-toggle="tab" 
                        href="#kt_tab_pane_2">
                        Text Editor
                    </a>
                </li>
                <li class="nav-item ml-3">
                    @php
                        $borrower = App\Models\Borrower::find($modelId);
                    @endphp
                    @livewire(
                            'uploads.upload-url',
                            [
                                'model' => $borrower,
                                'parentLivewireComponent' => 'comments.borrower-comments',
                                'parentListener' => 'refresh',
                                'buttonLabel' => 'Upload Photo',
                            ],
                            key('proof-of-payment-' . $modelId),
                        )
                </li>
            </ul>
            <div class="card-footer align-items-center">
                @switch($commentTab)
                    @case('textarea')
                        <textarea wire:model="commentMessage" class="form-control border-1 p-5" rows="3" placeholder="Write a comment..."></textarea>
                        @break
                    @case('summernote')
                        <div wire:ignore>
                            <div wire:model="commentMessage" class="summernote" id="promissory-note-terms-textarea-summernote"></div>
                        </div>
                        @break
                @endswitch
                <div class="d-flex align-items-center justify-content-end mt-5">
                    <div>
                        @if($commentMessage != '')
                            <button wire:click.prevent="saveComment" class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="saveComment">
                                <span wire:loading wire:target="saveComment" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span wire:loading.remove wire:target="saveComment">
                                    <i class="flaticon-comment icon-md"></i>
                                    COMMENT
                                </span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(event) {
        renderRecommendationMessageTextarea();

        window.addEventListener('render-summernote', function(event) {
            renderRecommendationMessageTextarea();
        });

        function renderRecommendationMessageTextarea() {
            $('#promissory-note-terms-textarea-summernote').summernote({
                height: 250,
                callbacks: {
                    onChange: function(event) {
                        @this.set('commentMessage', $(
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
                .summernote('editor.pasteHTML', @this.get('commentMessage'));
        }
    });
</script>


