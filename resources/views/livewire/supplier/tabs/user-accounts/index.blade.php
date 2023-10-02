<div>
    <div wire:loading class="col-md-12 my-3">
        <div class="w-100 d-flex justify-content-center align-items-center">
            <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
            <span class="text-dark-75 text-xl">Loading...</span>
        </div>
    </div>
    <div wire:loading.remove>
        @if ($users->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg"
                    style="margin-top: 0 !important">
                        <thead>
                            <th></th>
                            <th>Name</th>
                            <th>Email</th>
                            <th></th>
                            <th></th>
                        </thead>

                        <tbody>
                            @foreach($users as $user)
                            <tr class="po-row">
                                <td></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex align-items-center">
                                            @if ($user->file)
                                                <img src="{{ $user->file->url }}"
                                                    class="img-thumbnail img-fluid text-center" style="height: 45px; width: 45px; object-fit:fill">
                                            @else
                                                <div class="symbol symbol-45 symbol-light-primary">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($user->name) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="ml-3 d-flex">
                                                <div class="d-flex flex-col">
                                                    <a href="{{ route('users.show', $user->id) }}">
                                                        {{ $user->name }}
                                                    </a>
                                                    <span class="text-muted font-weight-bold">
                                                        #{{ $user->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    {{ $user->email }}
                                </td>
                                
                                <td class="text-right">
                                    <a wire:click="detach({{ $user->id }})"
                                        class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Detach user account" data-toggle="tooltip">
                                        <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                <rect x="0" y="0" width="24" height="24"/>
                                                <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                            </g>
                                        </svg><!--end::Svg Icon--></span>
                                    </a>
                                </td>
                                <td></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if (method_exists($users, 'links'))
                        <div class="w-100 d-flex justify-content-center">
                            {{ $users->links() }}
                        </div>
                    @endif
                </div>
            </div>
        @else
            <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-8x">
                        <!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg
                            xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"
                            height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24" />
                                <path
                                    d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z"
                                    fill="#000000" opacity="0.3" />
                                <path
                                    d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z"
                                    fill="#000000" />
                            </g>
                        </svg>
                        <!--end::Svg Icon-->
                    </span>
                    <span class="text-lg text-dark mt-5">
                        There are currently no user accounts.
                    </span>
                </div>
            </div>
        @endif
    </div>
</div>
