<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Permissions
                </h3>
            </div>
    
            {{-- <div class="card-toolbar">
                <a href="{{ route('claims.create') }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i>Create Claim
                </a>
            </div> --}}

            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedRole" name="filter" id="filter"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ $role->name }}</option>
                            @endforeach
                        </select>

                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">
                                <i class="la la-filter"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input wire:model="search" type="text" class="form-control" name="search"
                                    value="{{ request()->get('search') }}" placeholder="Search for..."/>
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
                        @if ($permissions->isNotEmpty())
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Roles</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($permissions as $permission)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $permission->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
    
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="bg-purple-100 py-1 px-3.5 text-purple-800 font-medium text-sm rounded-full mr-2">
                                                        Super Admin
                                                    </span>
                                                    @foreach ($permission->roles as $role)
                                                        <span class="bg-blue-100 py-1 px-3.5 text-blue-800 font-medium text-sm rounded-full mr-2">
                                                            {{ $role->name }}
                                                        </span>
                                                    @endforeach
                                                </div>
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
                                                            <a href="{{ route('admin.permissions.show', $permission->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View</span>
                                                            </a>
                                                        </li>
    
                                                        {{-- @if (!$claim->is_submitted)
                                                            <li class="navi-item">
                                                                <a href="{{ route('claims.edit', $claim->id) }}" class="navi-link">
                                                                    <span class="navi-icon"><i class="la la-pencil"></i></span>
                                                                    <span class="navi-text">Edit Claim</span>
                                                                </a>
                                                            </li>
    
                                                            <li class="navi-item">
                                                                <form class="navi-link" action="{{ route('claims.destroy', $claim->id) }}"
                                                                method="post">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button class="btn-delete-claim">
                                                                    <span class="navi-icon"><i class="la la-trash"></i></span>
                                                                    <span class="navi-text">Delete Claim</span>
                                                                    </button>
                                                                </form>
                                                            </li>
                                                        @endif --}}
                                                    </ul>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
    
                            <div class="d-flex justify-content-center">
                                {{ $permissions->links() }}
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
        $('#filter').on('change', function (e) {
            @this.set('selectedRole', e.target.value);
        });
    </script>
@endpush