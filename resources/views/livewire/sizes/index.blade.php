<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <span class="text-md">{{ session('message') }}</span>
            </div>
        </div>
    @endif

    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                Size
                </h3>
            </div>
        
                <div class="card-toolbar">
                <x-jet-button wire:click="openCreateModal">
                    <i class="icon-xl la la-plus text-white mr-2"></i>Create Size
                </x-jet-button>
        
                <x-jet-dialog-modal wire:model="isModal">
                    <x-slot name="title">
                    {{ $sizeId ? 'Edit' : 'Create' }} Size
                    </x-slot>
        
                    <x-slot name="content">
                    @include('livewire.sizes.create')
                    </x-slot>
                </x-jet-dialog-modal>
                </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                    </form>
                </div>
                </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        @if ($sizes->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th class="text-center">Unit Of Measurement</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">Width</th>
                                    <th class="text-center">Height</th>
                                    <th class="text-center">Length</th>
                                    <th class="text-center">Weight</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($sizes as $size)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($size->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $size->name }}
                                                </span>
                                                <span class="text-muted font-weight-bold">
                                                    #{{ $size->id }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $size->unit_of_measurement }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $size->quantity }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        @if($size->width)
                                            <div class="text-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $size->width }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($size->height)
                                            <div class="text-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $size->height }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($size->length)
                                            <div class="text-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $size->length }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($size->weight)
                                            <div class="text-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $size->weight }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        <div class="dropdown dropdown-inline">
                                            <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown"
                                            aria-haspopup="true" aria-expanded="true">
                                            <i class="ki ki-bold-more-ver"></i>
                                            </a>
                    
                                            <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="">
                                                <ul class="navi navi-hover">
                                                    <li class="navi-item">
                                                        <a href="{{ route('sizes.show', $size->id) }}" class="navi-link">
                                                            <span class="navi-icon"><i class="la la-eye"></i></span>
                                                            <span class="navi-text">View</span>
                                                        </a>
                                                    </li>
                                                    <li class="navi-item">
                                                        <a wire:click="openEditModal({{ $size->id }})" class="navi-link" style="cursor:pointer">
                                                            <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                            <span class="navi-text">Edit</span>
                                                        </a>
                                                    </li>
                                                    @if ($size->items->count() <= 0)
                                                    <li class="navi-item">
                                                        <a wire:click="confirm({{ $size->id }})"
                                                            class="navi-link" style="cursor: pointer">
                                                            <span class="navi-icon"><i class="la la-trash"></i></span>
                                                            <span class="navi-text">Delete</span>
                                                        </a>
                                                    </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @else
                            @include('livewire.sizes.empty')
                        @endif

                        @if(method_exists($sizes, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $sizes->links() }}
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
        window.addEventListener('swal:confirm', event => {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes, delete size!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.sizeId);
                }
            });
        });
    </script>
@endpush