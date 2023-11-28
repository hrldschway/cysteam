<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Comments
                </h3>
            </div>
        </div>
        <div class="card-body">
            <!--begin::Container-->
            <div class="d-flex flex-col">
                <!--begin::Body-->
                @foreach ($comments as $comment)
                    @php
                        $user = App\Models\User::find($comment->user_id);
                    @endphp
                    <!--begin::Item-->
                    <div class="d-flex mb-7">
                        <!--begin::Symbol-->
                        @if($user->file)
                            <div class="symbol symbol-circle symbol-50 mr-3" 
                                style="min-height: 50px; max-height: 50px; min-width: 50px; max-width: 50px; background-size: cover; background-position: center;">
                                <img alt="Pic" src="{{ $user->file->url }}">
                            </div>
                        @else
                            <div class="symbol symbol-circle mr-3 symbol-50 symbol-light-success">
                                <div class="symbol-label text-md">
                                    {{ getNameInitials($user->name) }}
                                </div>
                            </div>
                        @endif
                        <!--end::Symbol-->
                        <!--begin::Info-->
                        <div class="d-flex flex-column flex-row-fluid">
                            <!--begin::Info-->
                            <div class="d-flex align-items-center flex-wrap">
                                <a href="{{ route('users.show', $user->id) }}" class="text-dark-75 text-hover-primary font-size-lg font-weight-bolder">
                                    {{ $user->name }}
                                </a>
                                <span class="text-muted mx-2">&#x25CF;</span>
                                <span class="text-muted font-weight-normal flex-grow-1 font-size-sm">{{ $comment->created_at->diffForHumans() }}</span>
                                @if ($comment->user_id == auth()->user()->id)
                                    <i wire:click="removeComment({{ $comment->id }})" wire:loading.remove wire:target="removeComment({{ $comment->id }})"
                                        class="flaticon-delete-1 cursor-pointer text-danger" 
                                            title="Remove comment" data-toggle="tooltip"></i>
                                    <span wire:loading wire:target="removeComment({{ $comment->id }})" class="spinner spinner-track spinner-muted spinner-md mr-6" role="status" aria-hidden="true"></span>
                                @endif
                            </div>
                            <span class="text-dark-75 font-size-sm font-weight-normal">
                                {!! nl2br($comment->comment) !!}
                            </span>
                            <!--end::Info-->
                        </div>
                        <!--end::Info-->
                    </div>
                    <!--end::Item-->
                @endforeach
                <!--end::Body-->
            </div>
            <!--end::Container-->
            <!--begin::Footer-->
            <div class="card-footer align-items-center">
                <!--begin::Compose-->
                <textarea wire:model="commentMessage" class="form-control border-0 p-0" rows="2" placeholder="Write a comment..."></textarea>
                <div class="d-flex align-items-center justify-content-end mt-5">
                    <div>
                        @if($commentMessage != '')
                            <button wire:click.prevent="saveComment" class="btn btn-primary btn-md text-uppercase font-weight-bold  py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="saveComment">
                                <span wire:loading wire:target="saveComment" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span wire:loading.remove wire:target="saveComment">Comment</span>
                            </button>
                        @endif
                    </div>
                </div>
                <!--begin::Compose-->
            </div>
            <!--end::Footer-->
        </div>
    </div>
</div>

