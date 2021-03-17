<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3>Create Batch Delivery</h3>
                </div>
    
                <div class="card-body">
                    <div class="form-group row">
                        <label for="name" class="col-md-4 col-form-label text-md-right">Batch Delivery Name:</label>
                    
                        <div class="col-md-6 d-flex flex-col">
                            <input wire:model="name" type="text" class="form-control @error('name') is-invalid @enderror" placeholder="Batch Delivery Name" required autofocus>
                    
                            @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
    
                            <button wire:click="confirm()" type="submit" class="btn-primary py-3.5 px-4 mt-3 rounded font-weight-bolder align-self-end d-flex">
                                Save
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card card-custom mb-10 mt-5">
        <div class="card-body">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>
    
                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
            <div>
                <h5>Select Delivery</h5>
            </div>
            
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Delivered By</th>
                                    <th class="text-center">Contact No</th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($deliveries as $delivery)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <input type="checkbox" wire:model="selectedDeliveries" value="{{ $delivery->id }}" class="form-checkbox h-6 w-6 text-green-500 mr-3">
                                                @if($delivery->customer && (method_exists($delivery->customer, 'thumbnails') && $delivery->customer->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $delivery->customer->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($delivery->customer->company, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('customers.show', $delivery->customer->id) }}">
                                                            {{ $delivery->customer->company }} - ({{ $delivery->customer->personnel_name }})
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
    
                                        <td class="text-center">
                                            @if($delivery->deliverer)
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('users.show', $delivery->deliverer->id) }}">
                                                                {{ $delivery->deliverer->name }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
    
                                        <td class="text-center">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $delivery->contact_number }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!--end: Datatable-->
    
                        @if(method_exists($deliveries, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $deliveries->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#status').on('change', function (e) {
            @this.set('selectedStatus', e.target.value);
        });
    </script>

    <script>
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, create batch delivery!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.createBatchDelivery();
                }
            });
        });
    </script>
@endpush