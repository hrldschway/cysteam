<div>
    <div class="card card-custom gutter-b">
        <div class="d-flex justify-content-between align-items-center py-5 px-10">
            <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <a wire:click="changeTabDisplay('All Accounts', {{ null }})" 
                        class="nav-link @if ($accountTypeTab == 'All Accounts') active @endif 
                            cursor-pointer">All Accounts</a>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('{{ App\Enums\AccountType::ASSETS }}', {{ 1 }})" 
                        class="nav-link @if ($accountTypeTab == App\Enums\AccountType::ASSETS) active @endif  
                            cursor-pointer">{{ App\Enums\AccountType::ASSETS }}</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('{{ App\Enums\AccountType::LIABILITIES }}', {{ 2 }})" 
                        class="nav-link @if ($accountTypeTab == App\Enums\AccountType::LIABILITIES) active @endif  
                            cursor-pointer">{{ App\Enums\AccountType::LIABILITIES }}</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('{{ App\Enums\AccountType::EQUITY }}', {{ 3 }})" 
                        class="nav-link @if ($accountTypeTab == App\Enums\AccountType::EQUITY) active @endif  
                            cursor-pointer">{{ App\Enums\AccountType::EQUITY }}</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('{{ App\Enums\AccountType::INCOME }}', {{ 9 }})" 
                        class="nav-link @if ($accountTypeTab == App\Enums\AccountType::INCOME) active @endif  
                            cursor-pointer">{{ App\Enums\AccountType::INCOME }}</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('{{ App\Enums\AccountType::EXPENSES }}', {{ 10 }})" 
                        class="nav-link @if ($accountTypeTab == App\Enums\AccountType::EXPENSES) active @endif  
                            cursor-pointer">{{ App\Enums\AccountType::EXPENSES }}</button>
                </li>
                <li class="nav-item">
                    <button wire:click="changeTabDisplay('Archive', {{ null }})"
                        class="nav-link @if ($accountTypeTab == 'Archive') active font-weight-bold @endif 
                            cursor-pointer">Archive</button>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                <div class="form-group mb-0 mr-2">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search"
                            placeholder="Search for..." />
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
                @if($accountTypeTab != 'Archive')
                    <a wire:click="$emit('openModal', 'accounting.chart-of-accounts.form', {{ json_encode(['accountTypeTab' => $accountTypeTab, 'parentId' => $parentId]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Add chart of account" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div wire:loading class="col-md-12 my-3">
                <div class="w-100 d-flex justify-content-center align-items-center">
                    <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                    <span class="text-dark-75 text-xl">Loading...</span>
                </div>
            </div>
            <div wire:loading.remove>
                @if($parents->isNotEmpty() && $parentId != null)
                    <div class="row d-flex align-items-center pb-5">
                        @foreach ($parents as $parent)
                            <div class="d-flex align-items-center">
                                <button wire:click="viewCoa({{ $parent->id }})" class="btn btn-sm btn-clean font-weight-bold">{{ $parent->name }}</button>
                                @if($parent->id !== $parentId)
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mx-3 text-dark-25">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                                    </svg>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
                @if ($chartOfAccounts->isNotEmpty())
                    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                        <div class="row">
                            <table
                                class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline table-head-bg" style="margin-top: 0 !important">
                                <thead>
                                    <th></th>
                                    <th>
                                        Code
                                    </th>
                                    <th>
                                        Name
                                    </th>
                                    <th>
                                        Description
                                    </th>
                                    <th>
                                        Account Type
                                    </th>
                                    <th>
                                        Balance
                                    </th>
                                    <th>
                                        Updated At
                                    </th>
                                    <th></th>
                                </thead>
    
                                <tbody>
                                    @foreach ($chartOfAccounts as $chartOfAccount)
                                        <tr>
                                            <td style="width: 3%; padding-left: 10px !important">
                                                @if($chartOfAccount->is_locked)
                                                    <span class="svg-icon svg-icon-primary svg-icon-2x" title="Locked" data-toggle="tooltip"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Lock-circle.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <circle fill="#000000" opacity="0.3" cx="12" cy="12" r="10"/>
                                                            <path d="M14.5,11 C15.0522847,11 15.5,11.4477153 15.5,12 L15.5,15 C15.5,15.5522847 15.0522847,16 14.5,16 L9.5,16 C8.94771525,16 8.5,15.5522847 8.5,15 L8.5,12 C8.5,11.4477153 8.94771525,11 9.5,11 L9.5,10.5 C9.5,9.11928813 10.6192881,8 12,8 C13.3807119,8 14.5,9.11928813 14.5,10.5 L14.5,11 Z M12,9 C11.1715729,9 10.5,9.67157288 10.5,10.5 L10.5,11 L13.5,11 L13.5,10.5 C13.5,9.67157288 12.8284271,9 12,9 Z" fill="#000000"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="label font-weight-bolder label-light-dark label-inline">
                                                    {{ $chartOfAccount->code }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ $chartOfAccount->name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ $chartOfAccount->description ?? '' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ $chartOfAccount->account_type }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-md d-block">
                                                    @money($chartOfAccount->balance, 'PHP')
                                                </span>
                                            </td>
                                            <td>
                                                <span class="text-dark-75 line-height-md d-block">
                                                    {{ date('F j, Y', strtotime($chartOfAccount->updated_at)) }}
                                                </span>
                                            </td>
                                            <td class="text-right" style="width: 3%; padding-right: 10px !important">
                                                <div class="d-flex justify-content-end align-items-center">
                                                    @if($chartOfAccount->children->count() > 0)
                                                        <a wire:click="$emit('openModal', 'accounting.chart-of-accounts.view-children', {{ json_encode(['accountTypeTab' => $accountTypeTab, 'chartOfAccountId' => $chartOfAccount->id]) }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View child accounts" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <rect fill="#000000" opacity="0.3" x="4" y="5" width="16" height="2" rx="1"/>
                                                                    <rect fill="#000000" opacity="0.3" x="4" y="13" width="16" height="2" rx="1"/>
                                                                    <path d="M5,9 L13,9 C13.5522847,9 14,9.44771525 14,10 C14,10.5522847 13.5522847,11 13,11 L5,11 C4.44771525,11 4,10.5522847 4,10 C4,9.44771525 4.44771525,9 5,9 Z M5,17 L13,17 C13.5522847,17 14,17.4477153 14,18 C14,18.5522847 13.5522847,19 13,19 L5,19 C4.44771525,19 4,18.5522847 4,18 C4,17.4477153 4.44771525,17 5,17 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @endif
                                                    <a wire:click="viewCoa({{ $chartOfAccount->id }})"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View Chart of Account" data-toggle="tooltip">
                                                        <span class="svg-icon svg-icon-primary svg-icon-lg"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                <rect x="0" y="0" width="24" height="24"/>
                                                                <path d="M3,12 C3,12 5.45454545,6 12,6 C16.9090909,6 21,12 21,12 C21,12 16.9090909,18 12,18 C5.45454545,18 3,12 3,12 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                                <path d="M12,15 C10.3431458,15 9,13.6568542 9,12 C9,10.3431458 10.3431458,9 12,9 C13.6568542,9 15,10.3431458 15,12 C15,13.6568542 13.6568542,15 12,15 Z" fill="#000000" opacity="0.3"/>
                                                            </g>
                                                        </svg><!--end::Svg Icon--></span>
                                                    </a>
                                                    @if(!$chartOfAccount->is_locked && !$chartOfAccount->is_archived)
                                                        <a wire:click="archive({{ $chartOfAccount->id }})"
                                                            class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Archive" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M4,7 L20,7 L20,19.5 C20,20.3284271 19.3284271,21 18.5,21 L5.5,21 C4.67157288,21 4,20.3284271 4,19.5 L4,7 Z M10,10 C9.44771525,10 9,10.4477153 9,11 C9,11.5522847 9.44771525,12 10,12 L14,12 C14.5522847,12 15,11.5522847 15,11 C15,10.4477153 14.5522847,10 14,10 L10,10 Z" fill="#000000"/>
                                                                    <rect fill="#000000" opacity="0.3" x="2" y="3" width="20" height="4" rx="1"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @endif
                                                    @if($chartOfAccount->is_archived)
                                                        <a wire:click="unarchive({{ $chartOfAccount->id }})"
                                                            class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Unarchive" data-toggle="tooltip">
                                                            <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                                    <rect x="0" y="0" width="24" height="24"/>
                                                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                                                    <path d="M8.54301601,14.4923287 L10.6661,14.4923287 L10.6661,16.5 C10.6661,16.7761424 10.8899576,17 11.1661,17 L12.33392,17 C12.6100624,17 12.83392,16.7761424 12.83392,16.5 L12.83392,14.4923287 L14.9570039,14.4923287 C15.2331463,14.4923287 15.4570039,14.2684711 15.4570039,13.9923287 C15.4570039,13.8681299 15.41078,13.7483766 15.3273331,13.6563877 L12.1203391,10.1211145 C11.934804,9.91658739 11.6185961,9.90119131 11.414069,10.0867264 C11.4020553,10.0976245 11.390579,10.1091008 11.3796809,10.1211145 L8.1726869,13.6563877 C7.98715181,13.8609148 8.00254789,14.1771227 8.20707501,14.3626578 C8.29906387,14.4461047 8.41881721,14.4923287 8.54301601,14.4923287 Z" fill="#000000"/>
                                                                </g>
                                                            </svg><!--end::Svg Icon--></span>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
    
                            @if (method_exists($chartOfAccounts, 'links'))
                                <div class="w-100 d-flex justify-content-center">
                                    {{ $chartOfAccounts->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div wire:loading.remove wire:target="changeTabDisplay" class="w-100 d-flex justify-content-center">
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
        </div>
    </div>
</div>
