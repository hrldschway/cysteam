@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Payables</a>
    </li>
@endsection

@section('content')
    <div class="row">
        {{-- Total Outstanding Balance --}}
        <div class="col-xl-4">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">₱11,434,232.00</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                            Total Payables
                    </span>
                </div>
            </div>
        </div>
        {{-- Total Outstanding Balance --}}

               {{-- Total Outstanding Balance --}}
               <div class="col-xl-4">
                <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                    <div class="card-body">
                        <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">230</span>
                        <span class="font-weight-bold text-muted  font-size-sm">
                                Total Partners
                        </span>
                    </div>
                </div>
            </div>
            {{-- Total Outstanding Balance --}}
    </div>

    <div class="card card-custom mb-10">

        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Payables
                </h3>
            </div>
        </div>
    
        <div class="card-body">
            <div class="form-group w-100">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th class="text-left">Partner</th>
                            <th class="text-left">Balance</th>
                            <th class="text-left">Last Payment</th>
                            <th class="text-left">Last Payment At</th>
                            <th class="text-right"></th>
                        </tr>
                    </thead>
    
                    <tbody>
                        <tr>
                            <td class="text-left">Hanzam Jude</td>
                            <td class="text-left">₱4,550,000</td>
                            <td class="text-left">₱450,000</td>
                            <td class="text-left">1 week ago</td>
                            <td class="text-right">
                                <a href="{{ route('payables.transactions') }}" class="btn btn-sm btn-clean btn-icon"> 
                                    <i class="la la-eye"></i>
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
                {{-- @if(method_exists($collections, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $collections->links() }}
                    </div>
                @endif --}}
            </div>
        </div>
    </div>   
@endsection