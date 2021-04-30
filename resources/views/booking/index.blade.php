@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Bookings</a>
</li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCompleted }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Completed
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalInprogress }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total In Progress
                </span>
            </div>
        </div>
    </div>
</div>
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Booking
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('bookings.create') }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>Create Booking
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        {{-- @if ($bookings->isNotEmpty())
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchBooking"
                                    value="{{ request()->get('searchBooking') }}" placeholder="Search for..." />

        <div class="input-group-append">
            <button class="btn btn-secondary" type="submit">Search</button>
        </div>
    </div>
</div>
</form>
</div>
</div>
@endif --}}
<div class="dataTables_wrapper dt-bootstrap4 no-footer">
    <div class="row">
        <div class="col-md-12 table-responsive">
            @if ($bookings->isNotEmpty())
            <table
                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50 symbol-light-success">
                                    <div class="symbol-label font-size-h5">
                                        {{ strToUpper(substr($booking->customer->company, 0, 3)) }}
                                    </div>
                                </div>
                                <div class="ml-3">
                                    <a @if($booking->customer) href="{{ route('customers.show', $booking->customer->id) }}" @endif class="line-height-sm d-block pb-2">
                                        {{ object_get($booking->customer, 'company', null) }}
                                        @if(env('DISTRIBUTOR_POS') == 1)
                                            - ({{ object_get($booking->customer, 'extension_name', null) }})
                                        @else
                                            - ({{ object_get($booking->customer, 'personnel_name', null) }})
                                        @endif
                                        <span class="text-muted font-weight-bold"> #{{ $booking->id }} </span>
                                    </a>
                                    <span class="text-muted">{{ Carbon\Carbon::parse($booking->created_at)->format('F j, Y h:i:s A')}}</span>
                                    
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($booking->is_done == 0)
                                <span class="font-weight-bolder label label-sm label-light-danger label-inline p-2 min-w-45px">In-progress</span>
                            @else
                            <span class="font-weight-bolder label label-sm label-light-success label-inline p-2 min-w-45px">Completed</span>
                            @endif
                        </td>
                        <td class="text-right">
                            <div class="d-inline-flex">
                                <a href="{{ route('bookings.show', $booking->id) }}"
                                    class="btn btn-sm btn-clean btn-icon">
                                    <i class="la la-eye"></i>
                                </a>

                                @if(!$booking->cart)
                                    <a href="{{ route('bookings.edit', $booking->id) }}"
                                        class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                        <i class="la la-edit"></i>
                                    </a>
{{-- 
                                    <form class="d-inline" action="{{ route('bookings.destroy', $booking->id)}}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </form> --}}
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="d-flex justify-content-center">
                {{ $bookings->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
</div>
</div>
@endsection
 