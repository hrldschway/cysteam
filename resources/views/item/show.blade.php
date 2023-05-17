@extends('layouts.admin')

@section('title', 'Show Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Item Details</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Item Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        <!--begin::Button-->
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-primary font-weight-bolder m-2">
                            <i class="icon-xl la la-pencil" text-success mr-5></i>
                        </a>

                        <form class="d-inline" action="{{ route('items.destroy', $item->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                                <i class="icon-xl la la-trash"></i>
                            </button>
                        </form>
                        <!--end::Button-->
                    </div>
                </div>
                <div class="card-body">
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <div class="col-sm-12">
                                <!--begin: Datatable-->
                                <table
                                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                    <tbody>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Name</span>
                                            </td>
                                            <td>
                                                {{ $item->name }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Item Code</span>
                                            </td>
                                            <td>
                                                {{ $item->item_code }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Box Code</span>
                                            </td>
                                            <td>
                                                {{ $item->box_code }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Package Code</span>
                                            </td>
                                            <td>
                                                {{ $item->package_code }}
                                            </td>
                                        </tr>

                                        @if ($item->generic_name)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Generic Name</span>
                                                </td>
                                                <td>
                                                    {{ $item->generic_name }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->effects)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Effects</span>
                                                </td>
                                                <td>
                                                    {{ $item->effects }}
                                                </td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Price</span>
                                            </td>
                                            <td>
                                                @if ($item->price != 0)
                                                    @money($item->price ?? 0, 'PHP')
                                                    @if ($item->itemVariants->isNotEmpty()) | @endif
                                                @endif

                                                @if ($item->item_type == 'Services' && $item->itemVariants->isNotEmpty())
                                                    @php
                                                        $itemVariantCount = 1;
                                                    @endphp

                                                    @foreach ($item->itemVariants as $itemVariant)
                                                        {{ $itemVariant->variant->name }}
                                                        (@money($itemVariant->price ?? 0, 'PHP'))

                                                        @if ($item->itemVariants->count() > 1 && $itemVariantCount < $item->itemVariants->count())
                                                            @php
                                                                $itemVariantCount += 1;
                                                            @endphp
                                                            |
                                                        @endif
                                                    @endforeach
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Price with TAX</span>
                                            </td>
                                            <td>
                                                @money($item->vatable_price ?? 0, 'PHP')
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Costing Method</span>
                                            </td>
                                            <td>
                                                {{ $item->costing_method }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Reorder Point</span>
                                            </td>
                                            <td>
                                                {{ $item->reorder_point }}
                                            </td>
                                        </tr>

                                        @if(env('ACCOUNTING'))
                                            @php
                                                $incomeCoa = App\Models\ChartOfAccount::find($item->income_coa_id);
                                                $inventoryCoa = App\Models\ChartOfAccount::find($item->inventory_coa_id);
                                                $expenseCoa = App\Models\ChartOfAccount::find($item->expense_coa_id);
                                            @endphp
                                            @if($incomeCoa)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Income COA</span>
                                                    </td>
                                                    <td>
                                                        {{ $incomeCoa->code }}&nbsp;{{ $incomeCoa->name }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if($inventoryCoa && $item->item_type == App\Enums\ItemType::GOODS)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Inventory COA</span>
                                                    </td>
                                                    <td>
                                                        {{ $inventoryCoa->code }}&nbsp;{{ $inventoryCoa->name }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if($expenseCoa)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Expense COA</span>
                                                    </td>
                                                    <td>
                                                        {{ $expenseCoa->code }}&nbsp;{{ $expenseCoa->name }}
                                                    </td>
                                                </tr>
                                            @endif
                                        @endif

                                        @if($item->uom_quantity)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> UOM Quantity</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->uom_quantity, 4) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if($item->width)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Width</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->width, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if($item->height)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Height</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->height, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if($item->length)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Length</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->length, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if($item->weight)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Weight</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->weight, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->is_prescribed)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Prescribed</span>
                                                </td>
                                                <td>
                                                    @if ($item->is_prescribed)
                                                        <i class="la la-check text-success"></i>
                                                    @else
                                                        <i class="la la-remove text-danger"></i>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td>
                                                <span class="text-muted"> Brand</span>
                                            </td>
                                            <td>
                                                @if ($item->brand)
                                                    <a
                                                        href="{{ route('brands.show', $item->brand->id) }}">{{ $item->brand->name }}</a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <span class="text-muted"> Category</span>
                                            </td>
                                            <td>
                                                @if ($item->category && is_object($item->category))
                                                    <a
                                                        href="{{ route('categories.show', $item->category->id) }}">{{ $item->category->name }}</a>
                                                @else
                                                    <span>{{ $item->category }}</span>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td>
                                                <span class="text-muted"> Section</span>
                                            </td>
                                            <td>
                                                @if ($item->section)
                                                    <a
                                                        href="{{ route('sections.show', $item->section->id) }}">{{ $item->section->name }}</a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Item Type</span>
                                            </td>
                                            <td>
                                                {{ $item->item_type }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Month/s to notify before expiration</span>
                                            </td>
                                            <td>
                                                {{ $item->duration_before_expiration }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Documents: </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('medias.show', ['items', $item->id]) }}"
                                                    class="btn-link"> View Supporting Documents </a>
                                            </td>
                                        </tr>
                                    </tbody>

                                </table>
                                <!--end: Datatable-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Card-->
        </div>

        <div class="col-12">
            <div class="row">
                <div class="col-md-4">
                    @livewire('histories.item-price', ['itemId' => $item->id])
                </div>
                <div class="col-md-4">
                    @livewire('histories.item-purchase-price', ['itemId' => $item->id])
                </div>
                <div class="col-md-4">
                    @livewire('histories.item-supplier-price', ['itemId' => $item->id])
                </div>
            </div>
        </div>

        <div class="col-12">
            @livewire('inventories.item-inventories', ['itemId' => $item->id])
        </div>

        <div class="col-12">
            @livewire('item.variants', ['itemId' => $item->id])
        </div>

        <div class="col-12">
            @include('item.item-insights')
        </div>

        <div class="col-12">
            @livewire('item.item-counterparts', ['itemId' => $item->id], key(now()))
        </div>

        <div class="col-12">
            @livewire('items.sizes', ['itemId' => $item->id], key(now()))
        </div>

        @if ($item->item_type != App\Enums\ItemType::GOODS)
            <div class="col-12">
                @livewire('items.modifiers', ['itemId' => $item->id], key(now()))
            </div>
        @endif

        <div class="col-sm-12 table-responsive">
            @include('item.related.supplier')
        </div>

        <div class="col-sm-12 table-responsive">
            <x-items-table :items="$manufacturers" :modelName="'Manufacturer'" :columns="['name']"
                :header="['routeText' => 'Attach Manufacturer', 'routeName' => 'items.attachManufacturerForm', 'routeParameters' => $item->id]"
                :actionLinks="['show', 'destroy']" :detachParameters="[$item->id]" />
        </div>
    </div>
@endsection
