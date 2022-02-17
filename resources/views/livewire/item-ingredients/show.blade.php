
<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <p class="text-md">{{ session('message') }}</p>
            </div>
        </div>
    @endif
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Item Variant Ingredients
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('itemIngredients.create', [$item->id, $itemVariant->id]) }}" class="ml-3 btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Add Item Variant Ingredient
                </a>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i> Add Item Variant Ingredient
                </x-jet-button>
    
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $itemIngredientId ? 'Edit' : 'Add' }} Item Variant
                    </x-slot>
    
                    <x-slot name="content">
                        @if ($itemIngredientId)
                            @include('livewire.item-ingredients.edit')
                        @else
                            @include('livewire.item-ingredients.create')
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
                            <input wire:model="search" type="text" class="form-control"
                                name="search" placeholder="Search for..." />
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
                        @if ($itemIngredients->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="40%">Ingredients</th>
                                        <th>Quantity</th>
                                        <th>Cost</th>
                                        <th>UOM</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($itemIngredients as $itemIngredient)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if((method_exists($itemIngredient->ingredient, 'thumbnails') && $itemIngredient->ingredient->thumbnails()->isNotEmpty()))
                                                <img src="{{ $itemIngredient->ingredient->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            @if($itemIngredient->ingredient)
                                                                {{ strToUpper(substr($itemIngredient->ingredient->name, 0, 3)) }}
                                                            @endif
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if($itemIngredient->ingredient)
                                                            <a href="{{ route('items.show', $itemIngredient->ingredient->id) }}">
                                                                {{ $itemIngredient->ingredient->name }}
                                                            </a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                {{ $itemIngredient->quantity }}
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                {{ $itemIngredient->cost }}
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                {{ $itemIngredient->unit_of_measurement }}
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div>
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('itemIngredients.edit', [$item->id, $itemVariant->id, $itemIngredient->id]) }}"
                                                        class="btn btn-sm btn-clean btn-icon" data-toggle="tooltip" title="Edit Item Ingredient">
                                                        <i class="la la-edit"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <div wire:key="item-ingredient{{ $itemIngredient->id }}" class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
    
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $itemIngredient->id }})" class="navi-link" style="cursor:pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit</span>
                                                            </a>
                                                        </li>
    
                                                        <li class="navi-item">
                                                            <a wire:click="confirmDeleteItemIngredient({{ $itemIngredient->id }})"
                                                                class="navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                <span class="navi-text">Delete</span>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div class="d-flex justify-content-center">
                                {{ $itemIngredients->links() }}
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
        window.addEventListener('swal:confirmDeleteItemIngredient', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete item ingredient!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.itemIngredientId);
                }
            });
        });
    </script>
@endpush