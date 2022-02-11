<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Variants
            </h3>
        </div>
        <div class="card-toolbar">
            <a href="{{ route('itemVariants.create', $item->id) }}" class="ml-3 btn btn-primary">
                <i class="icon-xl la la-plus" text-success mr-5></i>Add Item Variant
            </a>
        </div>

        <div class="card-toolbar">
            <x-jet-button wire:click="openCreateModal">
                <i class="icon-xl la la-plus text-white mr-2"></i> Add Item Variant
            </x-jet-button>

            <x-jet-dialog-modal wire:model="isModal">
                <x-slot name="title">
                    {{ $itemVariantId ? 'Edit' : 'Add' }} Item Variant
                </x-slot>

                <x-slot name="content">
                    @if ($itemVariantId)
                        @include('livewire.item.item-variant-edit')
                    @else
                        @include('livewire.item.item-variant-create')
                    @endif
                </x-slot>

            </x-jet-dialog-modal>
        </div>
    </div>
    <div class="card-body">
        <div class="w-100">
            <form action="" method="GET">
                <div class="form-group">
                    <div class="input-group">
                        <input wire:model="search" type="text" class="form-control" name="search"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($itemVariants->isNotEmpty())
                    <table class="table table-responsive-md table-separate
                        table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th width="40%">Name</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Estimated Cost</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($itemVariants as $itemVariant)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($itemVariant->variant->name, 0, 3)) }}
                                            </div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                <a href="{{ route('variants.show', $itemVariant->variant_id) }}">
                                                    {{ $itemVariant->variant->name }}
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        @money($itemVariant->price ?? 0, 'PHP')
                                    </div>
                                </td>
                                <td>
                                    <div class="text-center">
                                        @money($itemVariant->estimated_cost ?? 0, 'PHP')
                                    </div>
                                </td>
                                <td class="text-right">
                                    <div>
                                        <div class="d-inline-flex">
                                            <a href="{{ route('itemVariants.show', [$itemVariant->item_id, $itemVariant->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>

                                            <a href="{{ route('itemVariants.edit', [$itemVariant->item_id, $itemVariant->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip"
                                                title="Edit Item Variant">
                                                <i class="la la-edit"></i>
                                            </a>

                                            <form class="d-inline"
                                                action="{{ route('itemVariants.destroy', [$itemVariant->item_id, $itemVariant->id]) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit"
                                                    data-toggle="tooltip" title='Delete Item Variant'>
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-center">
                        {{ $itemVariants->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
