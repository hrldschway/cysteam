@extends('layouts.admin')

@section('title', 'Collect')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Collect</h3>
            </div>

            <div class="card-body">
                {{-- Customer --}}
                <div class="form-group row">
                    <label for="name" class="col-md-4 col-form-label text-md-right">Customer:</label>
                    <a href="{{ route('customers.show', $customer->id) }}" class="col-md-4 col-form-label">
                        @if (!$customer->company)
                            {{ $customer->personnel_name }}
                        @else
                            {{ $customer->company }}
                        @endif
                    </a>
                </div>
                {{-- Customer --}}

                {{-- Outstanding Balance --}}
                <div class="form-group row">
                    <label for="balance" class="col-md-4 col-form-label text-md-right">Outstanding Balance:</label>
                    <span class="col-md-6 col-form-label">@money($customer->outstanding_balance ?? 0, 'PHP')</span>
                </div>
                {{-- Outstanding Balance --}}

                <form method="POST" action="{{ route('payments.store', $customer->id) }}">
                    @csrf
                    @include('payment._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
