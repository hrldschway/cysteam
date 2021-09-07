@extends('layouts.admin')

@section('title', 'Debts')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

<div class="row">
    {{-- Total Balance --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalDebts
                    ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Debts
                </span>
            </div>
        </div>
    </div>
    {{-- Total Balance --}}

    {{-- Total Customers --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $customers->count() }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Customers
                </span>
            </div>
        </div>
    </div>
    {{-- Total Customers --}}
</div>

@livewire('debts.index')

@endsection
