<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif 
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Modifier Items
                </h3>
            </div>
            <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Add Modifier Item
                </x-jet-button>

                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                        {{ $modifierItemId ? 'Edit' : 'Create' }} Modifier Item
                    </x-slot>

                    <x-slot name="content">
                        @if ($modifierItemId)
                            @include('livewire.modifiers.item-edit')
                        @else
                            @include('livewire.modifiers.item-create')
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
                                value="{{ request()->get('search') }}" placeholder="Search for..." />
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
                        @if ($modifierItems->isNotEmpty())
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th width="40%">Item</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th></th>
                                    </tr>
                                </thead>
    
                                <tbody>
                                    @foreach ($modifierItems as $modifierItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $modifierItem->item->id) }}">
                                                        {{ $modifierItem->item->name_with_brand }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div>
                                                {{ round($modifierItem->quantity, 3) }}
                                            </div>
                                        </td>
    
                                        <td>
                                            <div>
                                                @money($modifierItem->price ?? 0, 'PHP')
                                            </div>
                                        </td>
    
                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
    
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a wire:click="openEditModal({{ $modifierItem->id }})" class="navi-link" style="cursor: pointer">
                                                                <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                <span class="navi-text">Edit </span>
                                                            </a>
                                                        </li>
    
                                                        <li class="navi-item">
                                                            <li class="navi-item">
                                                                <a wire:click="confirmDeleteModifierItem({{ $modifierItem->id }})"
                                                                    class="navi-link" style="cursor: pointer">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete</span>
                                                                </a>
                                                            </li>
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
                                {{ $modifierItems->links() }}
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
        window.addEventListener('swal:confirmDeleteModifierItem', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete modifier item!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.modifierItemId);
                }
            });
        });
    </script>
@endpush