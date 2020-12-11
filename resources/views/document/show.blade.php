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
                    @if($model->images()->isNotEmpty())
                        <h3 class="text-center mb-4">Images</h3>

                        <div class="row">
                            @foreach($model->images() as $image)
                                <div class="col-md-3">
                                    <div class="card">
                                        <img class="card-img-top" style="max-height: 200px; min-height: 200px; object-fit: cover;" src="{{ Storage::url('/' . $image->id . '/' . $image->file_name) }}" alt="{{ class_basename($model) . ' ' . $model->id }} image.">

                                        <div class="card-body text-center">
                                            <a href="{{ route('medias.detachDocument', [$route, $model->id, $image->id])}}" class="btn btn-sm btn-danger font-weight-bolder m-2">
                                                <i class="icon-xl la la-remove"></i>
                                                Remove
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
{{-- End Documents --}}

@endsection
