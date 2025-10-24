<div>
    <div class="row">
        <div class="col-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b @if ($item->deleted_at) bg-danger @endif">
                <div class="card-body">
                    {{-- Profile-like Header Section --}}
                    <div class="d-flex align-items-start mb-7">
                        {{-- Item Image/Avatar --}}
                        <div class="flex-shrink-0 mr-7">
                            <div class="symbol symbol-150 symbol-lg-160 symbol-fixed position-relative">
                                @if($item->getFirstMediaUrl('items'))
                                    <img src="{{ $item->getFirstMediaUrl('items') }}" alt="{{ $item->name }}" class="symbol-label" style="object-fit: cover;">
                                @else
                                    <div class="symbol-label bg-light-primary d-flex align-items-center justify-content-center">
                                        <i class="flaticon2-box icon-4x text-primary"></i>
                                    </div>
                                @endif
                                @if($item->deleted_at)
                                    <div class="symbol-badge badge badge-danger badge-pill position-absolute" style="top: 10px; right: 10px;">
                                        Deleted
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Item Title and Quick Info --}}
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="mr-3">
                                    <h2 class="font-weight-bold text-dark mb-1">{{ $item->name }}</h2>
                                    <div class="d-flex align-items-center flex-wrap mt-2">
                                        @if($item->item_code)
                                            <span class="label label-light-primary label-inline font-weight-bold mr-2 mb-2">
                                                <i class="la la-barcode mr-1"></i>{{ $item->item_code }}
                                            </span>
                                        @endif
                                        @if($item->brand)
                                            <a href="{{ route('brands.show', $item->brand->id) }}" class="label label-light-info label-inline font-weight-bold mr-2 mb-2">
                                                <i class="la la-tag mr-1"></i>{{ $item->brand->name }}
                                            </a>
                                        @endif
                                        <span class="label label-light-{{ $item->item_type == 'Goods' ? 'success' : 'warning' }} label-inline font-weight-bold mr-2 mb-2">
                                            {{ $item->item_type }}
                                        </span>
                                        @if($item->is_rewardable)
                                            <span class="label label-light-warning label-inline font-weight-bold mr-2 mb-2">
                                                <i class="la la-star mr-1"></i>{{ $item->reward_points }} Points
                                            </span>
                                        @endif
                                    </div>
                                    @if($item->deleted_at)
                                        <div class="alert alert-custom alert-light-danger mt-3 mb-0 p-3">
                                            <div class="alert-text font-weight-normal">
                                                <i class="flaticon2-warning text-danger mr-2"></i>
                                                Deleted on {{ date('F j, Y', strtotime($item->deleted_at)) }} at {{ date('h:i A', strtotime($item->deleted_at)) }}
                                                @if ($item->deletedBy) by <strong>{{ $item->deletedBy->name }}</strong> @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Action Buttons --}}
                                <div class="my-3">
                                    @if(!$item->deleted_at)
                                        <button
                                            wire:click="$emit('openModal', 'item.sizes.form', {{ json_encode(['itemId' => $item->id]) }})"
                                            class="btn btn-light-primary font-weight-bolder btn-sm">
                                            <i class="la la-plus icon-sm"></i>
                                            Attach Size
                                        </button>

                                        <a wire:click="$emit('openModal', 'item.forms.update', {{ json_encode(['itemId' => $item->id]) }})"
                                            class="btn btn-icon btn-light btn-hover-primary btn-sm ml-2 cursor-pointer" data-toggle="tooltip" title="Edit Item">
                                            <i class="la la-pencil icon-lg"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Price Cards --}}
                            <div class="row mt-5">
                                <div class="col-md-6">
                                    <div class="bg-light-primary rounded p-4">
                                        <span class="text-muted font-weight-bold font-size-sm d-block">Price</span>
                                        <span class="text-dark font-weight-bolder font-size-h4">
                                            @money($item->price ?? 0, 'PHP')
                                        </span>
                                        @if ($item->item_type == 'Services' && $item->itemVariants->isNotEmpty())
                                            <div class="mt-2">
                                                @foreach ($item->itemVariants as $itemVariant)
                                                    <span class="badge badge-primary font-size-sm mr-1">
                                                        {{ $itemVariant->variant->name }}: @money($itemVariant->price ?? 0, 'PHP')
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light-success rounded p-4">
                                        <span class="text-muted font-weight-bold font-size-sm d-block">Price with TAX</span>
                                        <span class="text-dark font-weight-bolder font-size-h4">
                                            @money($item->vatable_price ?? 0, 'PHP')
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="separator separator-solid my-7"></div>
                    
                    {{-- Basic Information Section --}}
                    <h4 class="font-weight-bold text-dark mb-7">
                        <i class="flaticon2-information text-primary icon-lg mr-2"></i>
                        Basic Information
                    </h4>
                    <div class="row">
                        {{-- Box Code --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Box Code</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">{{ $item->box_code ?: '—' }}</div>
                        </div>

                        {{-- Package Code --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Package Code</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">{{ $item->package_code ?: '—' }}</div>
                        </div>

                        {{-- Costing Method --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Costing Method</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                <span class="label label-info label-inline font-weight-bold font-size-sm">{{ $item->costing_method }}</span>
                            </div>
                        </div>

                        @if ($item->generic_name)
                            {{-- Generic Name --}}
                            <div class="col-md-6 mb-7">
                                <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Generic Name</label>
                                <div class="text-dark-75 font-weight-normal font-size-lg">{{ $item->generic_name }}</div>
                            </div>
                        @endif

                        @if ($item->effects)
                            {{-- Effects --}}
                            <div class="col-md-6 mb-7">
                                <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Effects</label>
                                <div class="text-dark-75 font-weight-normal font-size-lg">{{ $item->effects }}</div>
                            </div>
                        @endif

                        {{-- Reorder Point --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Reorder Point</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                <a href="{{ route('inventories.reorderPoint') }}" class="text-primary font-weight-bolder">
                                    <i class="la la-bell mr-1"></i>{{ $item->reorder_point }}
                                </a>
                            </div>
                        </div>

                        @if ($item->uom_quantity)
                            {{-- UOM Quantity --}}
                            <div class="col-md-4 mb-7">
                                <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">UOM Quantity</label>
                                <div class="text-dark-75 font-weight-normal font-size-lg">{{ number_format($item->uom_quantity, 4) }}</div>
                            </div>
                        @endif

                        @if (env('ACCOUNTING'))
                            @php
                                $incomeCoa = App\Models\ChartOfAccount::find($item->income_coa_id);
                                $inventoryCoa = App\Models\ChartOfAccount::find($item->inventory_coa_id);
                                $expenseCoa = App\Models\ChartOfAccount::find($item->expense_coa_id);
                            @endphp
                            @if ($incomeCoa)
                                {{-- Income COA --}}
                                <div class="col-md-6 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Income COA</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ $incomeCoa->code }}&nbsp;{{ $incomeCoa->name }}</div>
                                </div>
                            @endif
                            @if ($inventoryCoa && $item->item_type == App\Enums\ItemType::GOODS)
                                {{-- Inventory COA --}}
                                <div class="col-md-6 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Inventory COA</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ $inventoryCoa->code }}&nbsp;{{ $inventoryCoa->name }}</div>
                                </div>
                            @endif
                            @if ($expenseCoa)
                                {{-- Expense COA --}}
                                <div class="col-md-6 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Expense COA</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ $expenseCoa->code }}&nbsp;{{ $expenseCoa->name }}</div>
                                </div>
                            @endif
                        @endif
                    </div>

                    {{-- Dimensions & Weight Section --}}
                    @if ($item->width || $item->height || $item->length || $item->weight)
                        <div class="separator separator-dashed my-7"></div>
                        <h4 class="font-weight-bold text-dark mb-7">
                            <i class="flaticon2-layers-1 text-success icon-lg mr-2"></i>
                            Dimensions & Weight
                        </h4>
                        <div class="row">
                            @if ($item->width)
                                <div class="col-md-3 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Width</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ number_format($item->width, 2) }}</div>
                                </div>
                            @endif

                            @if ($item->height)
                                <div class="col-md-3 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Height</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ number_format($item->height, 2) }}</div>
                                </div>
                            @endif

                            @if ($item->length)
                                <div class="col-md-3 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Length</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ number_format($item->length, 2) }}</div>
                                </div>
                            @endif

                            @if ($item->weight)
                                <div class="col-md-3 mb-7">
                                    <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Weight</label>
                                    <div class="text-dark-75 font-weight-normal font-size-lg">{{ number_format($item->weight, 2) }}</div>
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- Category & Classification Section --}}
                    <div class="separator separator-dashed my-7"></div>
                    <h4 class="font-weight-bold text-dark mb-7">
                        <i class="flaticon2-list-2 text-info icon-lg mr-2"></i>
                        Category & Classification
                    </h4>
                    <div class="row">
                        {{-- Category --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Category</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                @if ($item->category && is_object($item->category))
                                    <a href="{{ route('categories.show', $item->category->id) }}" class="text-primary font-weight-bolder">
                                        <i class="la la-folder mr-1"></i>{{ $item->category->name }}
                                    </a>
                                @elseif($item->category)
                                    <span>{{ $item->category }}</span>
                                @else
                                    —
                                @endif
                            </div>
                        </div>

                        {{-- Section --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Section</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                @if ($item->section)
                                    <a href="{{ route('sections.show', $item->section->id) }}" class="text-primary font-weight-bolder">
                                        <i class="la la-layer-group mr-1"></i>{{ $item->section->name }}
                                    </a>
                                @else
                                    —
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Additional Settings Section --}}
                    <div class="separator separator-dashed my-7"></div>
                    <h4 class="font-weight-bold text-dark mb-7">
                        <i class="flaticon2-gear text-warning icon-lg mr-2"></i>
                        Additional Settings
                    </h4>
                    <div class="row">
                        {{-- Expiration Notice --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Expiration Notification (Months)</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                <span class="label label-light-dark label-inline font-weight-bold">{{ $item->duration_before_expiration ?: 0 }}</span>
                            </div>
                        </div>

                        @if ($item->is_prescribed)
                            {{-- Prescribed --}}
                            <div class="col-md-4 mb-7">
                                <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Prescribed</label>
                                <div class="text-dark-75 font-weight-normal font-size-lg">
                                    @if ($item->is_prescribed)
                                        <span class="label label-success label-inline font-weight-bold">
                                            <i class="la la-check mr-1"></i>Yes
                                        </span>
                                    @else
                                        <span class="label label-danger label-inline font-weight-bold">
                                            <i class="la la-times mr-1"></i>No
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        {{-- Is Rewardable --}}
                        <div class="col-md-4 mb-7">
                            <label class="text-muted font-weight-bold font-size-sm mb-2 d-block">Rewardable</label>
                            <div class="text-dark-75 font-weight-normal font-size-lg">
                                @if ($item->is_rewardable)
                                    <span class="label label-success label-inline font-weight-bold">
                                        <i class="la la-check-circle mr-1"></i>Yes
                                    </span>
                                @else
                                    <span class="label label-light-danger label-inline font-weight-bold">
                                        <i class="la la-times-circle mr-1"></i>No
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Documents Section --}}
                    <div class="separator separator-dashed my-7"></div>
                    <h4 class="font-weight-bold text-dark mb-7">
                        <i class="flaticon2-file text-dark icon-lg mr-2"></i>
                        Documents
                    </h4>
                    <a href="{{ route('medias.show', ['items', $item->id]) }}" class="btn btn-light-primary font-weight-bolder">
                        <i class="la la-file-alt mr-2"></i>
                        View Supporting Documents
                    </a>
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div>
</div>
