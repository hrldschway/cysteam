<div class="card card-custom card-stretch gutter-b">
    <!--begin::Header-->
    <div class="card-header border-0">
        <h3 class="card-title font-weight-bolder text-dark"></h3>
        <div class="card-toolbar">
            <div class="dropdown dropdown-inline">
                <a href="{{ route('lots.expiration') }}" class="btn-light-primary btn-sm btn-link">
                    See All
                </a>
            </div>
        </div>
    </div>

    <div class="card-header align-items-center border-0 mt-4">
        <h3 class="card-title align-items-start flex-column">
            <span class="font-weight-bolder text-dark">Items will expire within 6 months</span>
            <span class="text-muted mt-3 font-weight-bold font-size-sm">Expiry Watcher</span>
        </h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-2">
        @foreach ($lots as $lot)
            <!--begin::Item-->
            @if (Carbon\Carbon::parse($lot->expiration_date)->lt(Carbon\Carbon::now()->addMonths(6)))
            <div class="d-flex align-items-center mb-10">
                <!--begin::Text-->
                <div class="d-flex flex-column flex-grow-1 font-weight-bold">
                    <a href="{{ route('lots.show', $lot->id) }}" class="text-dark text-hover-primary mb-1 font-size-lg">
                        {{ $lot->lot_number }}

                        <span class="label label-lg font-weight-bold label-light-danger label-inline">
                            @if (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 7)
                                Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now())) }} days
                            @elseif (Carbon\Carbon::parse($lot->expiration_date)->diffInDays(Carbon\Carbon::now()) < 31)
                                Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInWeeks(Carbon\Carbon::now())) }} weeks
                            @else
                                Expiration in {{ number_format(Carbon\Carbon::parse($lot->expiration_date)->diffInMonths(Carbon\Carbon::now())) }} months
                            @endif
                        </span>
                    </a>
                    <span class="text-muted">Quantity: {{ $lot->quantity }}</span>
                </div>
                <!--end::Text-->

                <!--begin::Dropdown-->
                <div class="dropdown dropdown-inline ml-2" data-toggle="tooltip" title="" data-placement="left" data-original-title="View expiry details">
                    <a href="{{ route('lots.show', $lot->id) }}" class="btn btn-hover-light-primary btn-sm btn-icon">
                        <i class="la la-eye"></i>
                    </a>
                </div>
                <!--end::Dropdown-->
            </div>
            @endif
            <!--end::Item-->
        @endforeach
    </div>
    <!--end::Body-->
</div>

