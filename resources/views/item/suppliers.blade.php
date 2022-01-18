<div class="card">
    <div class="card-header">
        <h3>Attach Supplier/s</h3>
    </div>

    <div class="card-body">
        {{-- Supplier --}}
        <div class="form-group row">
            <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

            <div class="col-md-6">
                <div wire:ignore>
                    <select wire:model="supplierId" id="supplier_id" name="supplier_id"></select>
                </div>

                @error('supplierId')
                    <span class="text-danger ml-4" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <a href="{{ route('suppliers.create') }}" class="btn-sm btn-light" target="_blank" style="max-height: 38.8px">
                <i class="icon-xl la la-plus"></i>
            </a>
        </div>
        {{-- Supplier --}}

        {{-- Price --}}
        <div class="form-group row">
            <label for="supplier_price" class="col-md-4 col-form-label text-md-right">Supplier Price:</label>

            <div class="col-md-6">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">₱</span>
                    </div>

                    <input wire:model.lazy="supplierPrice" id="supplier_price" type="text" name="supplier_price"
                        class="form-control @error('supplierPrice') is-invalid @enderror" placeholder="Supplier Price.">

                    @error('supplierPrice')
                        <span class="invalid-feedback mr-2" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>
            </div>
        </div>
        {{-- Price --}}

        {{-- Supplier Remarks --}}
        <div class="form-group row">
            <label for="supplier_remarks" class="col-md-4 col-form-label text-md-right">Supplier Remarks:</label>

            <div class="col-md-6">
            <textarea wire:model.lazy="supplierRemarks" id="supplier_remarks" name="supplier_remarks" rows="3" placeholder="Enter supplier remarks."
                class="form-control @error('supplierRemarks') is-invalid @enderror"></textarea>

            @error('supplierRemarks')
                <span class="invalid-feedback ml-4" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
            </div>
        </div>
        {{-- Supplier Remarks --}}

        <div class="form-group row mb-0">
            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                <button wire:click="attachSupplier" type="button" class="btn btn-primary">
                    Attach
                </button>
            </div>
        </div>
    </div>
</div>

@if ($supplierInputs)
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Supplier/s
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Supplier</th>
                                    <th>Price</th>
                                    <th>Remarks</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($supplierInputs as $key => $supplierInput)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @php
                                                            $supplier = App\Models\Supplier::find($supplierInput['supplierId']);
                                                        @endphp

                                                        {{ $supplier->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{-- {{ $supplierInput['supplierPrice'] }} --}}
                                                        @money($supplierInput['supplierPrice'] ?? 0 , 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $supplierInput['supplierRemarks'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <button wire:click="detachSupplier({{ $key }})" class="btn btn-sm btn-clean btn-icon" type="button">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif