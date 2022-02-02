<div>
    <div>
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Section
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('sections.create') }}" class="btn btn-primary">
                        <i class="icon-xl la la-plus" text-success mr-5></i> Create Section
                    </a>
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
                            @if($sections->isNotEmpty())
                            <!--begin: Datatable-->
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>No. Of Items</th>
                                        <th></th>
                                    </tr>
                                </thead>
        
                                <tbody>
                                    @foreach($sections as $section)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        @if($section)
                                                            {{ strToUpper(substr($section->name, 0, 3)) }}
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $section->name  }}
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $section->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $section->items->count()  }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
        
                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('sections.show', $section->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
        
                                                <a href="{{ route('sections.edit', $section->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-edit"></i>
                                                </a>
        
                                                <button wire:click="confirm({{ $section->id }})" class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @endif
        
                            @if(method_exists($sections, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $sections->links() }}
                            </div>
                            @endif
                        </div>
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
                confirmButtonText: "Yes, delete section!",
                cancelButtonText: "No, cancel!",
                reverseButtons: true
            }).then(function(result) {
                if (result.value) {
                    @this.confirmDelete(event.detail.sectionId);
                }
            });
        });
    </script>
@endpush
