<div>
    <div class="w-100 d-flex justify-content-between align-items-center mb-8">
        <div>
            <span class="font-weight-bolder" style="font-size: 30px">Posts</span>
        </div>
        <div class="d-flex">
            <div class="d-flex flex-nowrap mr-3">
                <div class="form-group mb-0">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control bg-transparent"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
            <button wire:click="$emit('openModal', 'posts.form')" class="btn btn-sm btn-primary">
                <i class="la la-plus"></i>
                Create Post
            </button>
        </div>
    </div>
    <div wire:loading class="col-md-12 mt-8">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        <div class="w-100 d-flex flex-column align-items-center">
            @if ($posts->isNotEmpty())
                <div class="row">
                    @foreach ($posts as $post)
                        <div class="col-md-6 mb-8">
                            <div class="d-flex bg-white p-5 rounded-xl" style="position: relative">
                                @switch($post->type)
                                    @case('Announcement')
                                    @case('Article')
                                        <div class="ribbon-target bg-primary text-xs position-absolute text-white p-2" style="top: -2px; right: 30px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                                            {{ $post->type }}
                                        </div>
                                        @break
                                    @case('Event')
                                    @case('Promotion')
                                        <div class="ribbon-target bg-success text-xs position-absolute text-white p-2" style="top: -2px; right: 30px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                                            {{ $post->type }}
                                        </div>
                                        @break
                                    @case('FAQ')
                                    @case('Guide')
                                        <div class="ribbon-target bg-warning text-xs position-absolute text-white p-2" style="top: -2px; right: 30px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                                            {{ $post->type }}
                                        </div>
                                        @break
                                    @case('News')
                                    @case('Policy')
                                        <div class="ribbon-target bg-info text-xs position-absolute text-white p-2" style="top: -2px; right: 30px; border-bottom-left-radius: 5px; border-bottom-right-radius: 5px;">
                                            {{ $post->type }}
                                        </div>
                                        @break
                                @endswitch
                                <div class="d-flex">
                                    @if ($post->media)
                                        <a href="{{ $post->media }}" target="_blank">
                                            <div class="mr-5 rounded-lg"
                                                style="
                                                    min-width: 150px; 
                                                    min-height: 150px; 
                                                    max-width: 150px; 
                                                    max-height: 150px; 
                                                    background-size: cover; 
                                                    background-position: center; 
                                                    background-repeat: no-repeat; 
                                                    background-image: url({{ $post->media }})">
                                            </div>
                                        </a>
                                    @else
                                        <div class="mr-5 rounded-lg"
                                            style="
                                                min-width: 150px; 
                                                min-height: 150px; 
                                                max-width: 150px; 
                                                max-height: 150px; 
                                                background-size: cover; 
                                                background-position: center; 
                                                background-repeat: no-repeat; 
                                                background-image: url('https://ucarecdn.com/607a2d70-3817-4663-a762-db57322d74ff/')">
                                        </div>
                                    @endif
                                    <div class="d-flex flex-column">
                                        <div class="d-flex flex-column mb-2">
                                            <a href="{{ route('posts.show', $post->id) }}" 
                                                class="text-xl font-weight-bolder text-dark line-height-sm mt-5 mr-2">
                                                {{ $post->title }}
                                                @if(!$post->readByUsers()->where('user_id', auth()->user()->id)->exists())
                                                    <span class="label label-danger px-3 label-pill label-inline mb-0">
                                                        New
                                                    </span>
                                                @endif
                                            </a>
                                            @if($post->published_at)
                                                <span class="text-sm text-muted">
                                                   {{ $post->posted_by == auth()->user()->id ? 'You' : $post->postedBy->name }} <span class="text-dark text-md">&bull;</span> {{ Carbon\Carbon::parse($post->published_at)->diffForHumans() }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="text-md post-content mb-1" style="max-height: 60px">
                                            {!! nl2br($post->content) !!}
                                        </span>
                                        <div>
                                            <a href="{{ route('posts.show', $post->id) }}">
                                                <span class="label label-primary px-4 text-uppercase font-weight-bold label-pill label-inline">
                                                    Read more
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="w-100 d-flex justify-content-center">
                    <div class="d-flex flex-col align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        @if ($search)
                            <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                        @else
                            <span class="text-lg text-dark mt-5">There are currently no posts.</span>
                        @endif
                    </div>
                </div>
            @endif
            @if (method_exists($posts, 'links'))
                <div class="w-100 d-flex justify-content-center">
                    <div>
                        {{ $posts->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .post-content {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
</style>
