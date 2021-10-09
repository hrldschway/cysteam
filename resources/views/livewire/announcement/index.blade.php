<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Announcement
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('announcements.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Create Announcement
                </a>
                <!--end::Button-->
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" ="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."
                                 />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" ="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            {{-- <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($announcements->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="w-20">Title</th>
                                    <th class="w-50">Details</th>
                                    <th class="w-20">User</th>
                                    <th class="w-10"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($announcements as $announcement)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($announcement->title, 0, 3)) }}</div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $announcement->title }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $announcement->details }}
                                            </span>
                                        </div>
                                    </td>

                                    <td>
                                        <div>
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $announcement->user->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                <i class="ki ki-bold-more-ver"></i>
                                            </a>

                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('announcements.show', $announcement->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View Details</span>
                                                        </a>
                                                    </li>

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
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $announcements->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div> --}}
        </div>
    </div>

    <div class="row">
        @foreach ($announcements as $announcement)
            <div class="col-xl-6">
                <div class="card card-custom gutter-b">
                    <div class="card-body">
                        <div>
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h4>{{ $announcement->title}}</h4>
                                    <div>
                                        <span class="text-md text-primary">Created by: {{ $announcement->user->name }},</span>
                                        <span class="text-md text-info">{{ $announcement->created_at }}</span>
                                    </div>
                                </div>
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
                            </div>
                            <div class="mt-5">
                                <p class="text-justify">{{ $announcement->details }}</p>
                            </div>
                            <div class="d-flex" style="overflow-x: scroll">
                                    @foreach($announcement->images() as $image)
                                    <div>
                                        <img class="card-img-top m-2" style="max-height: 200px; max-width: 200px; min-width: 200px; min-height: 200px; max-width: 200px; min-width: 200px; object-fit: cover;" 
                                        src="{{ $image->imageUrl }}" alt="{{ class_basename($announcement) . ' ' . $announcement->id }} image.">
                                        <div class="text-center">
                                            <a href="{{ route('medias.detachDocument', ['announcement', $announcement->id, $image->id])}}" class="btn btn-sm btn-danger m-2">
                                                <i class="icon-sm la la-remove"></i>
                                                Remove
                                            </a>
                                        </div>
                                    </div>
                                    @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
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