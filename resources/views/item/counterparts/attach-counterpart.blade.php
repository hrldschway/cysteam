@extends('layouts.admin')

@section('title', 'Add Label')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Item Counterpart</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Attach Item Counterpart</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('items.attachItemCounterpartStore', $item->id) }}">
                    @csrf

                    <input type="text" hidden value="{{ $item->id }}" name="item_id">

                    <div class="form-group row">
                        <label for="counterpart_id" class="col-md-4 col-form-label text-md-right">Items:</label>
                    
                        <div class="col-md-6">
                            <select name="counterpart_id" class="form-control searchable-select" id="counterpart_id" data-placeholder="Select a mode of payment.">
                                @foreach ($itemCounterparts as $itemCounterpart)
                                    <option value="{{ $itemCounterpart->id }}">
                                        {{ $itemCounterpart->name }}
                                    </option>
                                @endforeach
                            </select>
                    
                            @error('counterpart_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Attach
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
