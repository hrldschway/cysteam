@extends('layouts.admin')

@section('title', 'Lots')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('lots.index') }}" class="text-muted">Lots</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Expirations</a>
    </li>
@endsection

@section('content')
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Lots
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('lots.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Create Lot
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($lots->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Lot Number</th>
                                    <th>Expiration Date</th>
                                    <th>Days Remaining</th>
                                    <th>Quantity</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lots as $lot)
                                    @if (Carbon\Carbon::parse($lot->expiration_date)->lt(Carbon\Carbon::now()->addMonths(7)))
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">{{ strToUpper(substr($lot->lot_number, 0, 3)) }}</div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $lot->lot_number }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $lot->expiration_date }}</td>
                                            <td>
                                                <span class="text-danger line-height-sm d-block">
                                                    {{-- @if (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 7)
                                                        Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now())) }} days
                                                    @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 31)
                                                        Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInWeeks(Carbon\Carbon::now())) }} weeks
                                                    @else
                                                        Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInMonths(Carbon\Carbon::now())) }} months
                                                    @endif --}}
                                                    {{ $lot->expiration_date->diffForHumans()  }}
                                                </span>
                                            </td>
                                            <td>{{ $lot->quantity }}</td>
                                            <td class="text-right">
                                                <a href="{{ route('lots.show', $lot->id) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $lots->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div

@endsection
