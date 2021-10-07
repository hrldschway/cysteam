@extends('layouts.admin')

@section('title', 'Show Announcement')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('announcements.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Announcement Details</a>
    </li>
@endsection

@section('content')
<!--begin::Customer Customer Category-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Announcement Details
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('announcements.edit', $announcement->id) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-pencil" text-success mr-5></i> 
            </a> 

            <form class="d-inline" action="{{ route('announcements.destroy', $announcement->id)}}" method="post">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-delete-announcement font-weight-bolder m-2"
                    type="submit">
                    <i class="icon-xl la la-trash"></i>
                </button>
            </form>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                         @if($announcement->profilePhoto()->first())
                            <img src="{{ $announcement->profilePhoto()->first()->image_url }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                            <div class="col-4 offset-4 d-flex justify-content-around">
                                <a href="{{ route('medias.attachProfilePhotoForm', ['announcements', $announcement->id]) }}" class="btn btn-sm btn-primary"><i class="icon-xl la la-refresh"></i>Update</a>

                                <a href="{{ route('medias.detachDocument', ['announcements', $announcement->id, $announcement->profilePhoto()->first()->id]) }}" class="btn btn-sm btn-danger"><i class="icon-xl la la-remove"></i>Remove</a>
                            </div>
                        @else
                            <img src="{{ asset('images/avatar.jpg') }}" class="rounded mb-4 mx-auto d-block img-thumbnail text-center" style="width: 300px">

                            <div class="col-4 offset-4 d-flex justify-content-around">
                                <a href="{{ route('medias.attachProfilePhotoForm', ['announcements', $announcement->id]) }}" class="btn btn-sm btn-primary"><i class="icon-xl la la-plus"></i>Upload</a>
                            </div>
                        @endif
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                        <tbody>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Title</span>
                                </td>
                                <td>
                                    {{ $announcement->title }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">Details</span>
                                </td>
                                <td>
                                    {{ $announcement->details }}
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <span class="text-muted">User</span>
                                </td>
                                <td>
                                    {{ $announcement->user->name }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end::Customer Category-->

@endsection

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
    </script>
@endpush