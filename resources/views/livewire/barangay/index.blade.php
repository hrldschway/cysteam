<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Barangay
                </h3>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('barangays.create') }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Create Barangay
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
                        @if($barangays->isNotEmpty())
                        <!--begin: Datatable-->
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>Municipality</th>
                                    <th></th>
                                </tr>
                            </thead>
    
                            <tbody>
                                @foreach($barangays as $barangay)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    @if($barangay)
                                                        {{ strToUpper(substr($barangay->name, 0, 3)) }}
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $barangay->name  }}
                                                    </span>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $barangay->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
    
                                    <td>
                                        @if($barangay->municipality)
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a
                                                        href="{{ route('municipalities.show', $barangay->municipality->id) }}">
                                                        {{ $barangay->municipality->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                        @endif
                                    </td>
    
                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            <a href="{{ route('barangays.show', $barangay->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-eye"></i>
                                            </a>
    
                                            <a href="{{ route('barangays.edit', $barangay->id) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    {{-- 
                                            <form class="d-inline" action="{{ route('barangays.destroy', $barangay->id) }}"
                                                method="post">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-trash"></i>
                                                </button>
                                            </form> --}}
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @endif
    
                        @if(method_exists($barangays, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $barangays->links() }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
