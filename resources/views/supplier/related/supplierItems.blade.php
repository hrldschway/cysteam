{{-- Supplier Items --}}
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title float-left">
            <h3 class="card-label">
                Supplier Items
            </h3>
        </div>
        <div class="card-toolbar float-right">
            <!--begin::Button-->
            <a href="{{ route('supplierItems.create', $supplier->id) }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-md la la-plus" text-success mr-5></i> New Record
            </a>
            <!--end::Button-->
        </div>
    </div>

    <div class="card-body">
        @if($supplier->supplierItems->count())
        <!--begin::Table-->
        <div class="table-responsive">
            <table class="table table-head-custom table-head-bg table-borderless table-vertical-center">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Price</th>
                        <th colspan="2">Remarks</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supplier->supplierItems as $supplierItem)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-50 symbol-light-success">
                                    <div class="symbol-label font-size-h5">
                                        {{ strToUpper(substr($supplierItem->medicine->name, 0, 3)) }}</div>
                                </div>
                                <div class="ml-3">
                                    <span class="text-dark-75 font-weight-bold line-height-sm d-block pb-2">
                                        {{ $supplierItem->medicine->name }}
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td class="pl-0 py-8">
                            PHP {{ number_format($supplierItem->price, 2) }}
                        </td>

                        <td class="pl-0 py-8" colspan="2">
                            {{ $supplierItem->remarks }}
                        </td>

                        <td class="text-right pr-0">
                            <a href="{{ route('supplierItems.edit', ['supplier' => $supplier->id, 'supplierItem' => $supplierItem->id]) }}"
                                class="btn btn-icon btn-light btn-hover-primary btn-sm mr-3">
                                <i class="icon-xl la la-edit" mr-5></i>
                            </a>

                            <form class="d-inline"
                                action="{{ route('supplierItems.destroy', ['supplier' => $supplier->id, 'supplierItem' => $supplierItem->id])}}"
                                method="post">
                                @csrf

                                @method('DELETE')

                                <button class="btn btn-icon btn-light btn-hover-danger btn-sm" type="submit">
                                    <i class="icon-xl la la-trash" mr-5></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <!--end::Table-->
        @else
        <div class="text-center">
            <span class="h1">No Supplier Item</span>
        </div>
        @endif
    </div>
</div>
{{-- Supplier Items --}}
