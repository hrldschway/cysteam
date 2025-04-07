<div class="col-md-12 d-flex py-10">
    <div class="col-xl-6">
        <div class="d-flex justify-content-center">
            <img src="{{ asset('images/svg/collection.svg') }}" />
        </div>
    </div>
    <div class="col-xl-6 d-flex align-items-center">
        <div class="">
            <div class="text-justify">
                <span class="text-xl">
                    The collection is the list of all customers who have debts to your store or company. There have two sources of collection one is from the Debt, and the other one is when the Booking/POS transaction is credit.
                </span>
            </div>
            <div class="d-flex justify-content-end mt-5">
                <a class="btn btn-sm btn-primary" href="{{ route('bookings.create') }}">
                    <i class="flaticon-add icon-md"></i> Create Booking
                </a>
            </div>
        </div>
    </div>
</div>