@extends('layouts.admin')

@section('title', 'Add Attach Label')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Label</h3>
            </div>

            <div class="card-body">
                <form method="POST">
                    <div class="form-group row">
                        <label for="label_id" class="col-md-2 col-form-label text-md-right">Labels:</label>

                        <div class="col-md-6">
                            <select name="label_id" class="form-control" id="label_id">
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-12 d-flex justify-content-end mt-5">
            <div class="d-inline ml-2">
                <button type="submit" class="btn btn-primary">
                    Cancel
                </button>
            </div>
            <div class="d-inline ml-2">
                <button type="submit" class="btn btn-primary">
                    Attach & Attach Another
                </button>
            </div>
            <div class="d-inline ml-2">
                <button type="submit" class="btn btn-primary">
                    Attach Label
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
