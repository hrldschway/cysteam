<div class="row">
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <p class="text-md">{{ session('message') }}</p>
            </div>
        </div>
    @endif
    <div class="col-12">
        @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
            <div class="text-right">
                <a class="btn btn-primary" href="{{ route('endingInventories.create') }}">
                    <i class="icon-xl la la-plus"></i> Create Ending Inventory
                </a>
                <div class="card-toolbar">
                    <x-jet-button wire:click="openCreateModal">
                        <i class="icon-xl la la-plus text-white mr-2"></i>Create Department
                    </x-jet-button>
    
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            {{ $endingInventoryId ? 'Edit' : 'Create' }} Department
                        </x-slot>
    
                        <x-slot name="content">
                            @include('livewire.ending-inventories.create')
                        </x-slot>
                    </x-jet-dialog-modal>
                </div>
            </div>
        @endif
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Ending Inventory
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Requested By</th>
                                        <th class="text-center">Date Requested</th>
                                        <th class="text-center">State</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($endingInventories as $endingInventory)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if((method_exists($endingInventory->user, 'thumbnails') && $endingInventory->user->thumbnails()->isNotEmpty()))
                                                        <img src="{{ $endingInventory->user->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                @if($endingInventory->user)
                                                                    {{ strToUpper(substr($endingInventory->user->name, 0, 3)) }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($endingInventory->user)
                                                                <a href="{{ route('users.show', $endingInventory->user->id) }}">
                                                                    {{ $endingInventory->user->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ Carbon\Carbon::parse($endingInventory->requested_at)->format('F j, Y') }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    @if($endingInventory->is_completed)
                                                        {{ App\Enums\EndingInventoryState::COMPLETED() }}
                                                    @else
                                                        {{ App\Enums\EndingInventoryState::PENDING() }}
                                                    @endif
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('endingInventories.show', $endingInventory->id) }}" class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if(method_exists($endingInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $endingInventories->links() }}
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
                $(function(){
                    var start = moment("{{ request()->start ?? now() }}");
                    var end = moment("{{ request()->end ?? now() }}");
                    var startDate = "";
                    var endDate = "";
                    function cb(start, end, label) {
                        var title = '';
                        var range = '';

                        if ((end - start) < 100 || label == 'Today') {
                            title = 'Today:';
                            range = start.format('MMM D');
                        } else {
                            range = start.format('MMM D') + ' - ' + end.format('MMM D');
                        }

                        $('#kt_dashboard_daterangepicker_date').html(range);
                        $('#kt_dashboard_daterangepicker_title').html(title);
                    }

                    $('#kt_dashboard_daterangepicker').daterangepicker(
                {
                    startDate: start,
                    endDate: end,
                    opens: 'left',
                    buttonClasses: ['btn btn-default'],
                    applyClass: 'btn-small btn-primary',
                    cancelClass: 'btn-small',
                    format: 'YYYY-MM-DD',
                    separator: ' to ',
                    locale: {
                        applyLabel: 'Submit',
                        fromLabel: 'From',
                        toLabel: 'To',
                        customRangeLabel: 'Custom Range',
                        monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                        firstDay: 1
                    }
                    },
                    function(start, end, label) {
                        console.log("Callback has been called!");
                        startDate = start;
                        endDate = end;

                        cb(start, end, '');

                    });

                    $(document).on('click', '.daterangepicker .applyBtn', function(e) {
                        @this.set('startDateRange', startDate.format('YYYY-MM-DD'));
                        @this.set('endDateRange', endDate.format('YYYY-MM-DD'));

                        if (!startDate) {
                            @this.set('endDateRange', start.format('YYYY-MM-DD'));
                        }
                    });

                })
            </script>
            <script>
                $('#user').on('change', function (e) {
                    @this.set('user', e.target.value);
                });

                $('#source').on('change', function (e) {
                    @this.set('source', e.target.value);
                });
            </script>
        @endpush
