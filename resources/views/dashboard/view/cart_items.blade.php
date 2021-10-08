@extends('layouts.admin')

@section('title', 'Cart Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-primary">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Cart Items
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="search" value="{{ request()->search }}" placeholder="Search for..."/>
    
                                <input type="hidden" name="filter" value="{{ request()->filter }}">
                                <input type="hidden" name="start" value="{{ request()->start }}">
                                <input type="hidden" name="end" value="{{ request()->end }}">
    
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($cartItems->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Receipt No.</th>
                                        <th>Item</th>
                                        <th>Quantity</th>
                                        <th>Cost</th>
                                        <th>Unit Price</th>
                                        <th>Discount</th>
                                        <th>Amount</th>
                                        <th>Salesman</th>
                                        <th>Date</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($cartItems as $cartItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('reports.receiptDetail', $cartItem->cart->id) }}">
                                                        {{ $cartItem->cart->reference_number }}
                                                    </a>
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
													@if (isset($cartItem->item) && isset($cartItem->item->name_with_brand))
													{{ $cartItem->item->name_with_brand }}
													@endif
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $cartItem->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->cost ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->price_with_tax ?? 0 , 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->discount ?? 0 , 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($cartItem->total_amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @if ($cartItem->cart->salesman)
                                                        <a href="{{ route('users.show', $cartItem->cart->salesman->id) }}">
                                                            {{ $cartItem->cart->salesman->name }}
                                                        </a>
                                                    @endif
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ Carbon\Carbon::parse($cartItem->receipt_date)->format('F j, Y') . ' ' . Carbon\Carbon::parse($cartItem->created_at)->format('h:i A') }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('dashboard.cartItemCost', $cartItem->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center">
                                {{ $cartItems->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
