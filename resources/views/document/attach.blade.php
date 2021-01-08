@extends('layouts.admin')

@section('title', 'Attach Document')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Add Document</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('medias.attachDocumentStore', [$route, $id]) }}" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- Image Input Field --}}
                    <div class="form-group row">
                        <label for="image" class="col-md-4 col-form-label text-md-right">Image:</label>

                        <div class="col-md-6">
                            <input class="form-control-file @error('image') is-invalid @enderror" type="file" name="image" accept="image/*">

                            @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Image Input Field --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
