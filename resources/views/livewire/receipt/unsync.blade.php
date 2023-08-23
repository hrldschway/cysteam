<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Unsynced Carts
                </h3>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="row">
                <div class="col-md-12">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        @if ($paginatedCarts->isEmpty())
                            <div class="h1 text-center mt-12">
                                No Unsynced Carts
                            </div>
                        @else
                            <div wire:loading.remove>
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                                    id="kt_datatable">
                                    <thead>
                                        <tr>
                                            <th>Reference No.</th>
                                            <th>Customer</th>
                                            <th>User</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($paginatedCarts as $paginatedCart)
                                            <tr>
                                                <td class="whitespace-no-wrap">
                                                    {{ Arr::get($paginatedCart, 'document.fields.reference_number.stringValue') }}
                                                </td>
                                                <td class="whitespace-no-wrap">
                                                    <a
                                                        @if (Arr::get($paginatedCart, 'document.fields.customer.mapValue.fields.id.integerValue')) href="{{ route('customers.show', ['customer' => Arr::get($paginatedCart, 'document.fields.customer.mapValue.fields.id.integerValue')]) }}" @endif>
                                                        {{ Arr::get($paginatedCart, 'document.fields.customer.mapValue.fields.name.stringValue') }}
                                                    </a>
                                                </td>
                                                <td class="whitespace-no-wrap">
                                                    <a
                                                        @if (Arr::get($paginatedCart, 'document.fields.user.mapValue.fields.id.integerValue')) href="{{ route('users.show', ['user' => Arr::get($paginatedCart, 'document.fields.user.mapValue.fields.id.integerValue')]) }}" @endif>
                                                        {{ Arr::get($paginatedCart, 'document.fields.user.mapValue.fields.name.stringValue') }}
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div wire:loading class="col-md-12 my-8">
                                <div class="w-100 d-flex justify-content-center align-items-center">
                                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status"
                                        aria-hidden="true"></span>
                                    <span class="text-dark-75 text-xl">
                                        Loading...
                                    </span>
                                </div>
                            </div>
                            @if (method_exists($paginatedCarts, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $paginatedCarts->links() }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
