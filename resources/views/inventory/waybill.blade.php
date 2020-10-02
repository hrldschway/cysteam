@extends('layouts.admin')

@section('title', 'Attach Waybill')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Attach Waybill</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('inventories.attachWaybillStore', $inventory->id) }}">
                        @csrf

                        {{-- Waybill --}}
                        <div class="form-group row">
                            <label for="waybill" class="col-md-4 col-form-label text-md-right">Waybill:</label>

                            <div class="col-md-6">
                                <select name="waybill" class="form-control" id="waybill">
                                    @foreach ($waybills as $waybill)
                                        <option value="{{ $waybill->id }}">{{ ucwords($waybill->transaction_number) }} - {{ ucwords($waybill->consignee) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- Waybill --}}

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
