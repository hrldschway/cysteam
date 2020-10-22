@extends('layouts.admin')

@section('title', 'Show Documents')

@section('content')
{{-- Documents --}}
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Documents
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('medias.attachDocumentForm', [$route, $id]) }}" class="btn btn-primary font-weight-bolder m-2">
                <i class="icon-xl la la-plus" text-success="" mr-5=""></i>
                Attach Document
            </a> 
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-sm-12">
                    <!--begin: Datatable-->
                    @if($model->getMedia()->count())
                        <div class="row">
                            @foreach($images as $image)
                                    <div class="col-md-3">
                                        <img src="{{ Storage::url('/' . $image->id . '/' . $image->file_name) }}" class="img-thumbnail img-fluid" style="height: 200px" alt="">
                                        <a class="d-inline" href="{{ route('medias.detachDocument', [$route, $model->id, $image->id])}}">Remove</a>
                                    </div>
                            @endforeach
                        </div>
                    @endif
                    <!--end: Datatable-->
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Documents --}}

@endsection
