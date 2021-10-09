<div>
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-8 col-xl-8">
        <h3 class="card-label">
            Announcements
        </h3>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                <i class="icon-md la la-plus" text-success mr-5></i>Create Announcement
            </a>
            <!--end::Button-->
        </div>
    </div>

    <div class="row">
        @foreach ($announcements as $announcement)
            <div class="col-xl-8">
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $announcement->title}}</h4>
                                    <div>
                                        <span class="text-md text-primary">Created by: {{ $announcement->user->name }},</span>
                                        <span class="text-md text-info">{{ Carbon\Carbon::parse($announcement->create_at)->format('F j, Y H:i:s A') }}</span>
                                    </div>
                                </div>

                                @if ( $announcement->user->id == Auth::user()->id)
                                <div class="dropdown dropdown-inline">
                                    <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                        <i class="ki ki-bold-more-ver"></i>
                                    </a>
                                    
                                    <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                        <ul class="navi navi-hover">
                                            <li class="navi-item">
                                                <a href="{{ route('announcements.edit', $announcement->id) }}" class="navi-link">
                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                    <span class="navi-text">Edit</span>
                                                </a>
                                            </li>

                                            <li class="navi-item">
                                                <form action="{{ route('announcements.destroy', $announcement->id) }}"
                                                method="post">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a class="btn-delete-announcement navi-link" style="cursor: pointer">
                                                        <span class="navi-icon"><i class="la la-trash"></i></span>
                                                        <span class="navi-text">Delete</span>
                                                    </a>
                                                </form>
                                            </li>

                                            <li class="navi-item">
                                                <a href="{{ route('medias.attachDocumentForm', ['announcement', $announcement->id]) }}" class="navi-link">
                                                    <span class="navi-icon"><i class="la la-upload"></i></span>
                                                    <span class="navi-text">Upload Image</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div> 
                                @endif
                            </div>
                            <div class="mt-5">
                                <p class="text-justify">{{ $announcement->details }}</p>
                            </div>
                            <div class="d-flex" style="overflow-x: scroll">
                                @foreach($announcement->images() as $image)
                                <div>
                                    <img class="card-img-top m-2" style="max-height: 200px; max-width: 200px; min-width: 200px; min-height: 200px; object-fit: cover;" 
                                    src="{{ $image->imageUrl }}" alt="{{ class_basename($announcement) . ' ' . $announcement->id }} image.">
                                    @if ( $announcement->user->id == Auth::user()->id)
                                        <div class="text-center">
                                            <a href="{{ route('medias.detachDocument', ['announcement', $announcement->id, $image->id])}}" class="btn btn-sm btn-danger m-2">
                                                <i class="icon-sm la la-remove"></i>
                                                Remove
                                            </a>
                                        </div>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center">
        {{ $announcements->links() }}
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-announcement').on('click', function(e) {
                var form =  $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Announcement!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
        var myCarousel = document.querySelector('#myCarousel')
        var carousel = new bootstrap.Carousel(myCarousel)
    </script>
@endpush