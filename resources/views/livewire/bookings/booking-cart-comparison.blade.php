<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking to Cart Comparison
                </h3>
            </div>

            <div class="card-toolbar">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search item." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($bookingItems->isNotEmpty())
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Order</th>
                                        <th>Served</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- {{ dd($bookingItems) }} --}}

                                    {{-- @foreach ($bookingItems as $bookingItem)

                                    @endforeach --}}
                                </tbody>
                            </table>
{{-- 
                            @if(method_exists($bookingItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $bookingItems->links() }}
                                </div>
                            @endif --}}
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>