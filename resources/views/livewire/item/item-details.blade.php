<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b @if ($item->deleted_at) bg-danger @endif">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <div class="d-flex flex-col">
                            <h3 class="card-label">
                                Item Details
                            </h3>
                            @if($item->deleted_at)
                                <span class="text-sm text-white">
                                    This item is deleted — details are shown below for reference.
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="card-toolbar">
                        @if(!$item->deleted_at)
                            <button
                                wire:click="$emit('openModal', 'item.sizes.form', {{ json_encode(['itemId' => $item->id]) }})"
                                class="btn btn-sm btn-primary">
                                Attach Size
                            </button>

                            <a wire:click="$emit('openModal', 'item.forms.update', {{ json_encode(['itemId' => $item->id]) }})"
                                class="btn btn-sm btn-primary font-weight-bolder ml-2 cursor-pointer">
                                <i class="icon-md la la-pencil" text-success mr-5></i>
                            </a>
                        @else
                            <span class="label label-secondary label-inline text-danger font-weight-bolder">
                                Deleted
                            </span>
                        @endif
                    </div>
                </div>
                <div class="card-body pt-0">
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
                                                @if (!$item->deleted_at)
                                                    {{ $item->name }}
                                                @else
                                                    <div class="d-flex flex-col">
                                                        <span>{{ $item->name }}</span>
                                                        <span class="text-sm text-white">
                                                            Deleted on {{ date('F j, Y', strtotime($item->deleted_at)) }} at {{ date('h:i A', strtotime($item->deleted_at)) }}
                                                            @if ($item->deletedBy) by {{ $item->deletedBy->name }} @endif
                                                        </span>
                                                    </div>
                                                @endif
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
                                                    @if ($item->itemVariants->isNotEmpty())
                                                        |
                                                    @endif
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
                                                <a href="{{ route('inventories.reorderPoint') }}" class="text-dark">
                                                    {{ $item->reorder_point }}
                                                </a>
                                            </td>
                                        </tr>

                                        @if (env('ACCOUNTING'))
                                            @php
                                                $incomeCoa = App\Models\ChartOfAccount::find($item->income_coa_id);
                                                $inventoryCoa = App\Models\ChartOfAccount::find($item->inventory_coa_id);
                                                $expenseCoa = App\Models\ChartOfAccount::find($item->expense_coa_id);
                                            @endphp
                                            @if ($incomeCoa)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Income COA</span>
                                                    </td>
                                                    <td>
                                                        {{ $incomeCoa->code }}&nbsp;{{ $incomeCoa->name }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if ($inventoryCoa && $item->item_type == App\Enums\ItemType::GOODS)
                                                <tr>
                                                    <td style="width: 25%;">
                                                        <span class="text-muted"> Inventory COA</span>
                                                    </td>
                                                    <td>
                                                        {{ $inventoryCoa->code }}&nbsp;{{ $inventoryCoa->name }}
                                                    </td>
                                                </tr>
                                            @endif
                                            @if ($expenseCoa)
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

                                        @if ($item->uom_quantity)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> UOM Quantity</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->uom_quantity, 4) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->width)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Width</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->width, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->height)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Height</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->height, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->length)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Length</span>
                                                </td>
                                                <td>
                                                    {{ number_format($item->length, 2) }}
                                                </td>
                                            </tr>
                                        @endif

                                        @if ($item->weight)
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
                                                <span class="text-muted">
                                                    Reward Points
                                                </span>
                                            </td>
                                            <td>
                                                {{ $item->reward_points }}
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Is Rewardable
                                                </span>
                                            </td>
                                            <td>
                                                @if ($item->is_rewardable)
                                                    <i class="la la-check-circle-o icon-xl text-success"></i>
                                                @else
                                                    <i class="la la-times-circle-o icon-xl text-danger"></i>
                                                @endif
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
    </div>
</div>
