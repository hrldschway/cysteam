<div>
    <div class="card card-custom gutter-b">
        <div class="d-flex justify-content-between align-items-center py-5 px-10">
            <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <a wire:click="changeTabDisplay('All Accounts')" class="nav-link @if ($accountTypeTab == 'All Accounts') active @endif cursor-pointer">All Accounts</a>
                </li>
                @foreach ($accountTypes as $accountType)
                    <li class="nav-item">
                        <button wire:click.prevent="changeTabDisplay('{{ $accountType }}')" class="nav-link @if ($accountTypeTab == $accountType) active @endif  cursor-pointer">{{ $accountType }}</button>
                    </li>
                @endforeach
            </ul>
            <div class="form-group mb-0">
                <div class="input-group">
                    <input wire:model="search" type="search" class="form-control" name="search"
                        placeholder="Search for..." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            @if ($chartOfAccounts->isNotEmpty())
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg">
                                <thead>
                                    <tr>
                                        <td></td>
                                        <th style="padding-left: 13px !important">
                                            Code
                                        </th>
                                        <th style="padding-left: 13px !important">
                                            Name
                                        </th>
                                        @if ($accountTypeTab == 'All Accounts')
                                            <th>Account Type</th>
                                        @endif
                                        <th style="padding-left: 13px !important">
                                            Balance
                                        </th>
                                    </tr>
                                </thead>
    
                                <tbody>
                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                        <tr>
                                            <td style="width: 3%; padding-left: 10px !important">
                                                @if($chartOfAccount->is_locked)
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Lock-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                            <path d="M14.5,11 C15.0522847,11 15.5,11.4477153 15.5,12 L15.5,15 C15.5,15.5522847 15.0522847,16 14.5,16 L9.5,16 C8.94771525,16 8.5,15.5522847 8.5,15 L8.5,12 C8.5,11.4477153 8.94771525,11 9.5,11 L9.5,10.5 C9.5,9.11928813 10.6192881,8 12,8 C13.3807119,8 14.5,9.11928813 14.5,10.5 L14.5,11 Z M12,9 C11.1715729,9 10.5,9.67157288 10.5,10.5 L10.5,11 L13.5,11 L13.5,10.5 C13.5,9.67157288 12.8284271,9 12,9 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                @endif
                                            </td>
                                            <td style="padding-left: 13px !important">
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ $chartOfAccount->code }}
                                                </span>
                                            </td>
                                            <td style="padding-left: 13px !important">
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ $chartOfAccount->name }}
                                                </span>
                                            </td>
                                            @if ($accountTypeTab == 'All Accounts')
                                                <td style="padding-left: 13px !important">
                                                    <span class="text-dark-75 line-height-md d-block">
                                                        {{ $chartOfAccount->account_type }}
                                                    </span>
                                                </td>
                                            @endif
                                            <td style="padding-left: 13px !important">
                                                <span class="text-dark-75 line-height-md d-block">
                                                    @money($chartOfAccount->balance, 'PHP')
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
    
                            @if (method_exists($chartOfAccounts, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $chartOfAccounts->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @else
                <div class="w-100 d-flex justify-content-center">
                    <div class="d-flex flex-col align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        @if($search)
                            <span class="text-lg text-dark mt-5">No results found for "{{ $search }}".</span>
                        @else
                            <span class="text-lg text-dark mt-5">No results found.</span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
        {{-- <div class="card-body">
            <div class="tab-content mt-5" id="myTabContent">
                <div class="tab-pane fade show active" id="kt_tab_pane_1" role="tabpanel" aria-labelledby="kt_tab_pane_2">All Accounts</div>
                <div class="tab-pane fade" id="Assets" role="tabpanel" aria-labelledby="Assets">Assets</div>
                <div class="tab-pane fade" id="Liabilities" role="tabpanel" aria-labelledby="Liabilities">Liabilities</div>
                <div class="tab-pane fade" id="Equity" role="tabpanel" aria-labelledby="Equity">Equity</div>
                <div class="tab-pane fade" id="Income" role="tabpanel" aria-labelledby="Income">Income</div>
                <div class="tab-pane fade" id="Expenses" role="tabpanel" aria-labelledby="Expenses">Expenses</div>
            </div>
        </div> --}}
    </div>
</div>
