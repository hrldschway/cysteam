@extends('layouts.admin')

@section('title', 'Attach Agent')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Agent</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('agents.store', $trucking->id) }}">
                    @csrf
                    @include('agent._form')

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
