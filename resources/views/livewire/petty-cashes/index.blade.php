<div>
    <div class="card card-custom mb-10 mt-5">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..."/>

                    <div class="input-group-append">
                        <span class="input-group-text" type="submit">Search</span>
                    </div>
                </div>
            </div>
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isManager() || auth()->user()->isAdmin())
                <div class="card-toolbar">
                    <a href="{{ route('pettyCashes.create') }}" class="btn btn-primary">
                        <i class="icon-xl la la-plus"></i>Create Petty Cash
                    </a>
                </div>
            @endif
        </div>

        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Petty Cash
                </h3>
            </div>
            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="sortBy" name="sort" id="sort" class="form-control searchable-select">
                            <option value="all">All</option>
                            <option value="desc">Newest</option>
                            <option value="asc">Oldest</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit"><i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Description</th>
                                    <th>Budget Amount</th>
                                    <th>Final Balance</th>
                                    <th>Difference</th>
                                    <th class="text-right"></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pettyCashes as $pettyCash)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($pettyCash->employee && (method_exists($pettyCash->employee, 'thumbnails') && $pettyCash->employee->thumbnails()->isNotEmpty()))
                                                    <img src="{{ $pettyCash->employee->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($pettyCash->employee->first_name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('employees.show', $pettyCash->employee->id) }}">
                                                            {{ $pettyCash->employee->first_name . ' ' . $pettyCash->employee->last_name }}
                                                        </a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $pettyCash->description }}
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($pettyCash->budget_amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($pettyCash->final_balance ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($pettyCash->difference ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                <a href="{{ route('pettyCashes.show', $pettyCash->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>

                                                @if ($pettyCash->disbursements->isEmpty())
                                                    <a href="{{ route('pettyCashes.edit', $pettyCash->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                                        <i class="la la-edit"></i>
                                                    </a>

                                                    <form class="d-inline" action="{{ route('pettyCashes.destroy', $pettyCash->id)}}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        @if(method_exists($pettyCashes, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $pettyCashes->links() }}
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
        $('#sort').on('change', function (e) {
            @this.set('sortBy', e.target.value);
        });
    </script>
@endpush
