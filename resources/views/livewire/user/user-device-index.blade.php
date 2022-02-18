<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                User Devices
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            {{-- <a href="{{ route('users.attachReceiveNotificationForm', $user->id) }}" class="btn btn-primary">
                <i class="icon-xl la la-cog" text-success="" mr-5=""></i> Manage
            </a> --}}
            <!--end::Button-->
        </div>
    </div>

    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table
                        class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Model</th>
                                <th>Device ID</th>
                                <th>State</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($userDevices as $userDevice)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr(object_get($userDevice, 'model', null), 0, 3)) }}
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ object_get($userDevice, 'model', 'Unavailable') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ object_get($userDevice, 'device_id', null) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ object_get($userDevice, 'state', null) }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        @if ($userDevice->state === App\Enums\DeviceState::ACTIVE)
                                            <div class="dropdown dropdown-inline">
                                                <a href="#"
                                                    class="btn btn-clean btn-hover-light-primary btn-sm btn-icon"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="true">
                                                    <i class="ki ki-bold-more-ver"></i>
                                                </a>

                                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right"
                                                    style="">
                                                    <ul class="navi navi-hover">

                                                        <li class="navi-item">
                                                            <form
                                                                action="{{ route('users.logoutUserDevice', [$user->id, $userDevice->id]) }}"
                                                                method="post">
                                                                @csrf
                                                                @method('POST')
                                                                <a id="logout-user-device" class="navi-link"
                                                                    style="cursor: pointer">
                                                                    <span class="navi-icon">
                                                                        <i class="la la-trash"></i>
                                                                    </span>
                                                                    <span class="navi-text">Logout</span>
                                                                </a>
                                                            </form>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->

                    @if (method_exists($userDevices, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $userDevices->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('#logout-user-device').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Logout user from device!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
