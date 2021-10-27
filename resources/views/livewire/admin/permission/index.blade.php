<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Permissions
                </h3>
            </div>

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
                                                        @if ($role->name == 'Manager')
                                                            <span class="bg-primary py-1 px-3.5 text-white font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @elseif ($role->name == 'Admin')
                                                            <span class="bg-success py-1 px-3.5 text-white font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @elseif ($role->name == 'Cashier')
                                                            <span class="bg-info py-1 px-3.5 text-white font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @elseif ($role->name == 'Purchaser')
                                                            <span class="bg-danger py-1 px-3.5 text-white font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @elseif ($role->name == 'Accountant')
                                                            <span class="bg-secondary py-1 px-3.5 text-black font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @elseif ($role->name == 'Supplier')
                                                            <span class="bg-warning py-1 px-3.5 text-black font-medium text-sm rounded-full mr-2">
                                                                {{ $role->name }}
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        </td>
    
                                        <td class="text-right">
                                            <div class="dropdown dropdown-inline">
                                                <a href="#" class="btn btn-clean btn-hover-light-primary btn-sm btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>
    
                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right">
                                                    <ul class="navi navi-hover">
                                                        <li class="navi-item">
                                                            <a href="{{ route('admin.permissions.show', $permission->id) }}" class="navi-link">
                                                                <span class="navi-icon"><i class="la la-eye"></i></span>
                                                                <span class="navi-text">View</span>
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