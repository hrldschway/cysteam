@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('content')
<div class="row">
    {{-- Receipts --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-lg">Total Receipts </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    {{ $totalCartsCount }}
                 </span>
            </div>
        </div>
    </div>
    {{-- Receipts --}}

    {{-- Items --}}
    <div class="col-xl-6">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="font-weight-bold text-muted  font-size-lg">Total Sales of Items </span>
                <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-0 d-block">
                    @money($totalGrossProfit ?? 0, 'PHP')
                </span>
            </div>
        </div>
    </div>
    {{-- Items --}}

    {{-- Salespersons --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">Total Sales by Salespersons{{ $totalGrossProfit }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <tbody>
                        @foreach ($users as $user)
                        <tr>
                            <td>
                                <a href="{{ route('users.show', $user->id) }}">{{ $user->name }}</a>
                            </td>
                            <td>@money($user->salesperson_gross_profit ?? 0, 'PHP')</td>
                        </tr>
                        @endforeach
                    </tbody>
                </span>
            </div>
        </div>
    </div>
    {{-- Salespersons --}}
    {{-- Principals --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">Sales of Principals</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <tbody>
                        @foreach ($suppliers as $supplier)
                        <tr>
                            <td>
                                <a href="{{ route('suppliers.show', $supplier->id) }}">{{ $supplier->name }}</a>
                            </td>
                            <td>@money($supplier->total_sales ?? 0, 'PHP')</td>
                        </tr>
                        @endforeach
                    </tbody>
                </span>
            </div>
        </div>
    </div>
    {{-- Principals --}}

    {{-- Channels --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">Total Sales of Channels</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <tbody>
                        @foreach ($customerCategories as $key => $customerCategory)
                            <tr>
                                <td>
                                    @if($customerCategory['id'])
                                        <a href="{{ route('customerCategories.show', $customerCategory['id']) }}">
                                            {{ $customerCategory['name'] }}
                                        </a>
                                    @else
                                        <span>{{ $customerCategory['name'] }}</span>
                                    @endif
                                </td>
                                <td>@money($customerCategory['sales'] ?? 0, 'PHP')</td>
                            </tr>
                        @endforeach
                    </tbody>
                </span>
            </div>
        </div>
    </div>
    {{-- Channels --}}
    {{-- Areas --}}
    <div class="col-xl-6">
        <div class="card card-custom gutter-b">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">Total Sales of Areas </span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <tbody>
                        @foreach ($municipalities as $key => $municipality)
                            <tr>
                                <td>
                                    @if($municipality['id'])
                                        <a href="{{ route('municipalities.show', $municipality['id']) }}">
                                            {{ $municipality['name'] }}
                                        </a>
                                    @else
                                        <span>{{ $municipality['name'] }}</span>
                                    @endif
                                </td>
                                <td>@money($municipality['sales'] ?? 0, 'PHP')</td>
                            </tr>
                        @endforeach
                    </tbody>
                </span>
            </div>
        </div>
    </div>
    {{-- Areas--}}
</div>

@endsection