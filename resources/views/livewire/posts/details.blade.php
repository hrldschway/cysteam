<div>
    @if ($post->posted_by == auth()->user()->id)
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Post Details
                    </h3>
                </div>
                <div class="card-toolbar">
                    @if ($post->media)
                        <a wire:click="confirmDeleteFile({{ $post->id }})" class="btn btn-sm btn-danger d-flex align-items-center">
                            Remove Photo
                        </a>
                    @else
                        @livewire(
                            'uploads.upload-photo',
                            [
                                'model' => $post,
                                'sourceClass' => get_class($post),
                                'parentLivewireComponent' => 'posts.details',
                                'parentListener' => 'refresh',
                                'buttonLabel' => 'Upload Photo',
                            ],
                            key('profile-photo-' . $post->id),
                        )
                    @endif
                    <a wire:click="$emit('openModal', 'posts.form', {{ json_encode(['postId' => $post->id,]) }})"
                        class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2" title="Update post" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                    <a wire:click="delete({{ $post->id }})"
                        class="btn btn-icon btn-light btn-hover-danger btn-sm ml-2" title="Delete post" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        @if ($post->media)
                            <div class="rounded" style="
                                width: 100%; 
                                height: 200px; 
                                background-size: cover;
                                background-position: center;
                                background-repeat: no-repeat;
                                background-image: url('{{ $post->media }}')"
                                >
                            </div>
                        @else
                            <div class="d-flex justify-content-center align-items-center bg-light-primary rounded" style="height: 200px; width: 100%">
                                <h1 class="symbol-label text-primary  fw-bold">{{ getNameInitials($post->title) }}</h1>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-9">
                        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table
                                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                        <tbody>
                                            <tr>
                                                <td class="align-top" style="width: 25%;">
                                                    <span class="text-muted">
                                                        Title
                                                    </span>
                                                </td>
            
                                                <td class="align-top">
                                                    {{ $post->title }}
                                                </td>
                                            </tr>
                                            
                                            <tr>
                                                <td class="align-top" style="width: 25%;">
                                                    <span class="text-muted">
                                                        Type
                                                    </span>
                                                </td>
            
                                                <td class="align-top">
                                                    {{ $post->type }}
                                                </td>
                                            </tr>

                                            <tr>
                                                <td class="align-top" style="width: 25%;">
                                                    <span class="text-muted">
                                                        Is published
                                                    </span>
                                                </td>
            
                                                <td class="align-top">
                                                    @if ($post->is_published)
                                                        <span wire:click="unpublish({{ $post->id }})" class="label label-light-primary px-4 text-uppercase font-weight-bold label-inline cursor-pointer">
                                                            Published
                                                            <span class="svg-icon svg-icon-primary svg-icon-sm ml-1"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Navigation\Double-check.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <polygon points="0 0 24 0 24 24 0 24"/>
                                                                    <path d="M9.26193932,16.6476484 C8.90425297,17.0684559 8.27315905,17.1196257 7.85235158,16.7619393 C7.43154411,16.404253 7.38037434,15.773159 7.73806068,15.3523516 L16.2380607,5.35235158 C16.6013618,4.92493855 17.2451015,4.87991302 17.6643638,5.25259068 L22.1643638,9.25259068 C22.5771466,9.6195087 22.6143273,10.2515811 22.2474093,10.6643638 C21.8804913,11.0771466 21.2484189,11.1143273 20.8356362,10.7474093 L17.0997854,7.42665306 L9.26193932,16.6476484 Z" fill="#000000" fill-rule="nonzero" opacity="0.3" transform="translate(14.999995, 11.000002) rotate(-180.000000) translate(-14.999995, -11.000002) "/>
                                                                    <path d="M4.26193932,17.6476484 C3.90425297,18.0684559 3.27315905,18.1196257 2.85235158,17.7619393 C2.43154411,17.404253 2.38037434,16.773159 2.73806068,16.3523516 L11.2380607,6.35235158 C11.6013618,5.92493855 12.2451015,5.87991302 12.6643638,6.25259068 L17.1643638,10.2525907 C17.5771466,10.6195087 17.6143273,11.2515811 17.2474093,11.6643638 C16.8804913,12.0771466 16.2484189,12.1143273 15.8356362,11.7474093 L12.0997854,8.42665306 L4.26193932,17.6476484 Z" fill="#000000" fill-rule="nonzero" transform="translate(9.999995, 12.000002) rotate(-180.000000) translate(-9.999995, -12.000002) "/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </span>
                                                    @else
                                                        <span wire:click="publish({{ $post->id }})" 
                                                            class="label label-primary px-4 text-uppercase font-weight-bold label-pill label-inline cursor-pointer">
                                                            Publish
                                                        </span>
                                                    @endif
                                                </td>
                                            </tr>

                                            @if($post->published_at)
                                                <tr>
                                                    <td class="align-top" style="width: 25%;">
                                                        <span class="text-muted">
                                                            Date Published
                                                        </span>
                                                    </td>
                
                                                    <td class="align-top">
                                                        {{ date('F j, Y h:i:s A', strtotime($post->published_at)) }}
                                                    </td>
                                                </tr>
                                            @endif
            
                                            <tr>
                                                <td class="align-top" style="width: 25%;">
                                                    <span class="text-muted">
                                                        Content
                                                    </span>
                                                </td>
                                                <td class="align-top">
                                                    {!! nl2br($post->content) !!}
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if($readers->isNotEmpty())
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Readers
                        </h3>
                    </div>
                </div>
                <div class="card-body pt-0">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <thead>
                                        <th>User</th>
                                        <th>Read at</th>
                                    </thead>
                                    <tbody>
                                        @foreach ($readers as $user)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('users.show', $user->id) }}">
                                                        {{ $user->name }}
                                                    </a>
                                                </td>
                                                <td>
                                                    {{ date('F j, Y h:i:s A', strtotime($user->pivot->read_at)) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                @if (method_exists($readers, 'links'))
                                    <div class="w-100 d-flex justify-content-center">
                                        <div>
                                            {{ $readers->links() }}
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif    
    @else
        <div class="row">
            <div class="col-md-6">
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div class="mb-3" style="
                            height: 250px;
                            background-size:cover;
                            background-position:center;
                            background-repeat: no-repeat;
                            background-image: url({{ $post->media }})
                        "></div>
                        <div class="d-flex flex-column">
                            <div class="d-flex justify-content-between">
                                <div class="d-flex flex-column line-height-md mb-2 mr-3">
                                    <span class="text-xl font-weight-bolder line-height-sm">
                                        {{ $post->title }}
                                    </span> 
                                    @if($post->published_at)
                                        <span class="text-sm text-muted">
                                        {{ $post->postedBy->name }} <span class="text-dark text-md">&bull;</span> {{ Carbon\Carbon::parse($post->published_at)->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                                @switch($post->type)
                                    @case('Announcement')
                                    @case('Article')
                                        <span class="label label-primary px-4 text-uppercase font-weight-bold label-pill label-inline">
                                            {{ $post->type }}
                                        </span>
                                        @break
                                    @case('Event')
                                    @case('Promotion')
                                        <span class="label label-success px-4 text-uppercase font-weight-bold label-pill label-inline">
                                            {{ $post->type }}
                                        </span>
                                        @break
                                    @case('FAQ')
                                    @case('Guide')
                                        <span class="label label-warning px-4 text-uppercase font-weight-bold label-pill label-inline">
                                            {{ $post->type }}
                                        </span>
                                        @break
                                    @case('News')
                                    @case('Policy')
                                        <span class="label label-info px-4 text-uppercase font-weight-bold label-pill label-inline">
                                            {{ $post->type }}
                                        </span>
                                        @break
                                    @default
                                        
                                @endswitch
                            </div>
                            <span>
                                {!! nl2br($post->content) !!}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
