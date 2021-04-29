@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Bookings</a>
</li>
@endsection

@section('content')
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
                                        (Booking #{{ $booking->id }})
                                    </a>
                                    <span class="text-muted">{{ Carbon\Carbon::parse($booking->created_at)->format('F j, Y h:i:s A')}}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if ($booking->is_done == 0)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-danger" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            @else
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-success" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                </svg>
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

                                    <form class="d-inline" action="{{ route('bookings.destroy', $booking->id)}}"
                                        method="post">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                            <i class="la la-trash"></i>
                                        </button>
                                    </form>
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
 