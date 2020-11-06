@extends('layouts.admin')

@section('title', 'Create Shelve')

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <div class="row justify-content-end">
                    <div class="w-100">
                        <form action="" method="GET">
                            <div class="form-group">
                                <div class="input-group">
                                    <input type="text" class="form-control" name="searchMedicine" placeholder="Search for..."/>
    
                                    <div class="input-group-append">
                                        <button class="btn btn-secondary" type="submit">Search</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="row">
                    @foreach ($medicines as $medicine)
                    <div class="col-md-4">
                        <div class="d-flex mb-10">
                            <div class="symbol symbol-50 symbol-2by3 flex-shrink-0 mr-2">
                                <div class="d-flex flex-column">
                                    <div class="symbol-label mb-3"
                                        style="background-image: url(https://teens.drugabuse.gov/sites/default/files/images/prescription_medicine_bottles.jpg)">
                                    </div>
                                    <a href="#" class="btn btn-light-primary font-weight-bolder py-2 font-size-sm jquery-add-to-cart" data-medicine="{{ $medicine->id }}"><i class="ki ki-plus icon-xs"></i> Cart</a>
                                </div>
                            </div>
                            <div class="d-flex flex-column flex-grow-1 my-lg-0 m-1 pr-1">
                                <a href="{{ route('medicines.show', [$medicine->id]) }}"
                                    class="text-dark-75 font-weight-bolder text-hover-primary font-size-lg">
                                    {{ $medicine->name }}
                                </a>
                                <span class="text-muted font-weight-bold font-size-lg">
                                    <span class="text-dark-75">₱{{ $medicine->item_price }}</span>
                                </span>
                                <span class="text-muted font-size-sm">
                                    Generic Name: 
                                    <div>{{ $medicine->generic_name }}</div>
                                </span>
                                <span class="text-muted font-size-sm mb-3">
                                    Qty: {{ $medicine->inventories->sum('quantity') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="d-flex justify-content-center"></div>
            </div>
            @if(method_exists($medicines, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $medicines->links() }}
                        </div>
            @endif
        </div>
    </div>

    <div class="col-md-5 basket-wrapper">
        @include('cart.basket')
    </div>
</div>
@endsection
