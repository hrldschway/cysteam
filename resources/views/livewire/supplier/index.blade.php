<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Suppliers
            </h3>
        </div>
        <div class="card-toolbar">
            {{-- <a href="{{ route('suppliers.create') }}" class="btn btn-sm btn-primary">
                <i class="icon-md la la-plus" text-success mr-5></i> Create Supplier
            </a> --}}
            <button wire:click="$emit('openModal', 'supplier.form')" class="btn btn-sm btn-primary">
                <i class="icon-md la la-plus"></i>
                Create Supplier
            </button>
        </div>
    </div>

    <div class="card-body col-12">
        <div class="row d-flex justify-content-center">
            <div class="col-md-6">
                <div class="input-group">
                    <input wire:model="search" type="search" class="form-control" placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedStatus" name="status" id="status"
                            class="form-control searchable-select">
                            <option value="Principal">Principal</option>
                            <option value="All">All</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Principal
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div wire:loading class="col-md-12 mt-8">
            <div class="w-100 d-flex justify-content-center align-items-center">
                <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                <span class="text-dark-75 text-xl">Loading...</span>
            </div>
        </div>
        <div wire:loading.remove class="col-md-12 dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if($suppliers->isNotEmpty())
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    @if(env('ACCOUNTING'))
                                        <th>
                                            Chart Of Account
                                        </th>
                                    @endif
                                    <th>Email</th>
                                    <th>Contacts</th>
                                    <th>Mode Of Payment</th>
                                    <th>Terms</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($suppliers as $supplier)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($supplier, 'thumbnails') && $supplier->thumbnails()->isNotEmpty()))
                                                <img src="{{ $supplier->thumbnails()->first()->thumbnail_url }}"
                                                        class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($supplier->name, 0, 3)) }}
                                                    </div>
                                                </div>
                                        @endif

                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplier->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    @if(env('ACCOUNTING'))
                                        <td>
                                            @if($supplier->chartOfAccount)
                                                <a href="/chart-of-accounts/overview?accountTypeTab={{ urldecode('Liabilities') }}&parentId={{ $supplier->chartOfAccount->id }}" target="_blank">
                                                    {{ $supplier->chartOfAccount->name }}
                                                </a>
                                            @endif
                                        </td>
                                    @endif

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplier->email }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplier->contacts }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplier->mode_of_payment }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $supplier->terms }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>


                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('suppliers.show', $supplier->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>

                                            <a wire:click="$emit('openModal', 'supplier.form', {{ json_encode(['supplierId' => $supplier->id]) }})"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
                                            @if(auth()->user()->hasRole('Super Admin'))
                                                <button wire:click="delete({{ $supplier->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @if(method_exists($suppliers, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $suppliers->links() }}
                            </div>
                        @endif
                    @else
                        <div class="w-100 d-flex justify-content-center">
                            <div class="d-flex flex-col align-items-center">
                                <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                        <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                @if ($search)
                                    <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                                @else
                                    <span class="text-lg text-dark mt-5">There are currently no suppliers.</span>
                                @endif
                            </div>
                        </div>
                    @endif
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
@endpush