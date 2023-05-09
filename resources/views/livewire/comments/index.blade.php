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
                            <div class="symbol symbol-circle symbol-50 mr-3">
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
                                <a href="{{ route('users.show', $user->id) }}" class="text-dark-75 text-hover-primary font-size-lg font-weight-bolder pr-6">
                                    {{ $user->name }}
                                </a>
                                <span class="text-muted font-weight-normal flex-grow-1 font-size-sm">{{ $comment->created_at->diffForHumans() }}</span>
                                @if ($comment->user_id == auth()->user()->id)
                                    <i wire:click="removeComment({{ $comment->id }})" 
                                        class="flaticon-delete-1 cursor-pointer text-danger" 
                                            title="Remove comment" data-toggle="tooltip"></i>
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
                <textarea wire:model.lazy="commentMessage" class="form-control border-0 p-0" rows="2" placeholder="Write a comment..."></textarea>
                <div class="d-flex align-items-center justify-content-end mt-5">
                    <div>
                        <button wire:click="saveComment" type="button" class="btn btn-primary btn-md text-uppercase font-weight-bold chat-send py-2 px-6">
                            Comment
                        </button>
                    </div>
                </div>
                <!--begin::Compose-->
            </div>
            <!--end::Footer-->
        </div>
    </div>
</div>

