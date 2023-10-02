<div>
    <div class="card card-custom gutter-b">
        <div class="d-flex justify-content-between align-items-center py-5 px-10">
            <ul class="nav nav-tabs nav-tabs-line">
                <li class="nav-item">
                    <a wire:click="changeTabDisplay('supplier-items')" 
                        class="nav-link @if ($supplierTab == 'supplier-items') active @endif 
                            cursor-pointer">Supplier Items</a>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('purchase-orders')" 
                        class="nav-link @if ($supplierTab == 'purchase-orders') active @endif  
                            cursor-pointer">Purchase Orders</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('discounts')" 
                        class="nav-link @if ($supplierTab == 'discounts') active @endif  
                            cursor-pointer">Discounts</button>
                </li>
                <li class="nav-item">
                    <button wire:click.prevent="changeTabDisplay('user-accounts')" 
                        class="nav-link @if ($supplierTab == 'user-accounts') active @endif  
                            cursor-pointer">User Accounts</button>
                </li>
                <li class="nav-item">
                    <a href="/suppliers/{{ $supplier->id }}?supplierTab={{ urldecode('upload-image') }}" 
                        class="nav-link @if ($supplierTab == 'upload-image') active @endif  
                            cursor-pointer">Upload Image</a>
                </li>
            </ul>
            <div class="d-flex align-items-center">
                @if($supplierTab == 'supplier-items')
                    <a href="{{ route('suppliers.itemsInventoryActivities', $supplier->id) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-2" title="Items inventory activities" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M10.5,5 L19.5,5 C20.3284271,5 21,5.67157288 21,6.5 C21,7.32842712 20.3284271,8 19.5,8 L10.5,8 C9.67157288,8 9,7.32842712 9,6.5 C9,5.67157288 9.67157288,5 10.5,5 Z M10.5,10 L19.5,10 C20.3284271,10 21,10.6715729 21,11.5 C21,12.3284271 20.3284271,13 19.5,13 L10.5,13 C9.67157288,13 9,12.3284271 9,11.5 C9,10.6715729 9.67157288,10 10.5,10 Z M10.5,15 L19.5,15 C20.3284271,15 21,15.6715729 21,16.5 C21,17.3284271 20.3284271,18 19.5,18 L10.5,18 C9.67157288,18 9,17.3284271 9,16.5 C9,15.6715729 9.67157288,15 10.5,15 Z" fill="#000000"/>
                                <path d="M5.5,8 C4.67157288,8 4,7.32842712 4,6.5 C4,5.67157288 4.67157288,5 5.5,5 C6.32842712,5 7,5.67157288 7,6.5 C7,7.32842712 6.32842712,8 5.5,8 Z M5.5,13 C4.67157288,13 4,12.3284271 4,11.5 C4,10.6715729 4.67157288,10 5.5,10 C6.32842712,10 7,10.6715729 7,11.5 C7,12.3284271 6.32842712,13 5.5,13 Z M5.5,18 C4.67157288,18 4,17.3284271 4,16.5 C4,15.6715729 4.67157288,15 5.5,15 C6.32842712,15 7,15.6715729 7,16.5 C7,17.3284271 6.32842712,18 5.5,18 Z" fill="#000000" opacity="0.3"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                    <a href="{{ route('suppliers.exportSupplierItem', $supplier->id) }}" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-2" title="Export supplier items" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <polygon points="0 0 24 0 24 24 0 24"/>
                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                <path d="M14.8875071,11.8306874 L12.9310336,11.8306874 L12.9310336,9.82301606 C12.9310336,9.54687369 12.707176,9.32301606 12.4310336,9.32301606 L11.4077349,9.32301606 C11.1315925,9.32301606 10.9077349,9.54687369 10.9077349,9.82301606 L10.9077349,11.8306874 L8.9512614,11.8306874 C8.67511903,11.8306874 8.4512614,12.054545 8.4512614,12.3306874 C8.4512614,12.448999 8.49321518,12.5634776 8.56966458,12.6537723 L11.5377874,16.1594334 C11.7162223,16.3701835 12.0317191,16.3963802 12.2424692,16.2179453 C12.2635563,16.2000915 12.2831273,16.1805206 12.3009811,16.1594334 L15.2691039,12.6537723 C15.4475388,12.4430222 15.4213421,12.1275254 15.210592,11.9490905 C15.1202973,11.8726411 15.0058187,11.8306874 14.8875071,11.8306874 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                    <a wire:click="$emit('openModal', 'supplier.tabs.supplier-items.form', {{ json_encode(['supplierId' => $supplier->id, 'supplierItemId' => null]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm mr-2" title="Add supplier item" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                @endif
                @if($supplierTab == 'purchase-orders')
                    @if($filterToggle == 'state')
                        <div class="mr-2">
                            <div class="input-group d-flex flex-nowrap">
                                <select wire:model="selectedState" id="state-select" class="form-control searchable-select">
                                    <option value="All">All</option>
                                    @foreach($purchaseOrderStates as $purchaseOrderState)
                                        <option value="{{ $purchaseOrderState }}">{{ $purchaseOrderState }}</option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text" type="submit">State<i class="la la-filter"></i></span>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if($filterToggle == 'search')
                        <div class="form-group mb-0 mr-2">
                            <div class="input-group">
                                <input wire:model="search" type="search" class="form-control" name="search"
                                    placeholder="Search for..." />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    @endif
                    <a wire:click="toggleFilter" class="btn btn-icon btn-light btn-hover-primary btn-sm" title="Add supplier item" data-toggle="tooltip">
                        <div wire:loading.remove wire:target="toggleFilter">
                            <span class="svg-icon svg-icon-primary svg-icon-md"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                @if ($filterToggle == 'search')
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M5,4 L19,4 C19.2761424,4 19.5,4.22385763 19.5,4.5 C19.5,4.60818511 19.4649111,4.71345191 19.4,4.8 L14,12 L14,20.190983 C14,20.4671254 13.7761424,20.690983 13.5,20.690983 C13.4223775,20.690983 13.3458209,20.6729105 13.2763932,20.6381966 L10,19 L10,12 L4.6,4.8 C4.43431458,4.5790861 4.4790861,4.26568542 4.7,4.1 C4.78654809,4.03508894 4.89181489,4 5,4 Z" fill="#000000"/>
                                    </g>
                                @else
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                        <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"/>
                                    </g>
                                @endif
                            </svg><!--end::Svg Icon--></span>
                        </div>
                        <div wire:loading wire:target="toggleFilter">
                            <span class="spinner spinner-track spinner-primary spinner-md mr-6" role="status" aria-hidden="true"></span>
                        </div>
                    </a>
                @endif
                @if($supplierTab == 'discounts')
                    <a wire:click="$emit('openModal', 'supplier.tabs.discounts.form', {{ json_encode(['supplierId' => $supplier->id]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm" title="Add supplier discount" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                @endif
                @if($supplierTab == 'user-accounts')
                    <a wire:click="$emit('openModal', 'supplier.tabs.user-accounts.form', {{ json_encode(['supplierId' => $supplier->id]) }})" class="btn btn-icon btn-light btn-hover-primary btn-sm" title="Add user account" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-2x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Code\Plus.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M11,11 L11,7 C11,6.44771525 11.4477153,6 12,6 C12.5522847,6 13,6.44771525 13,7 L13,11 L17,11 C17.5522847,11 18,11.4477153 18,12 C18,12.5522847 17.5522847,13 17,13 L13,13 L13,17 C13,17.5522847 12.5522847,18 12,18 C11.4477153,18 11,17.5522847 11,17 L11,13 L7,13 C6.44771525,13 6,12.5522847 6,12 C6,11.4477153 6.44771525,11 7,11 L11,11 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                @endif
                @if($supplierTab != 'discounts' && $supplierTab != 'upload-image' && $supplierTab != 'purchase-orders' && $supplierTab != 'user-accounts')
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search"
                                placeholder="Search for..." />
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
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
                @switch($supplierTab)
                    @case('supplier-items')
                            @livewire('supplier.tabs.supplier-items.index', ['supplierId' => $supplier->id, 'search' => $search])
                        @break
                    @case('purchase-orders')
                            @livewire('supplier.tabs.purchase-orders.index', ['supplierId' => $supplier->id, 'search' => $search])
                        @break
                    @case('discounts')
                            @livewire('supplier.tabs.discounts.index', ['supplierId' => $supplier->id])
                        @break
                    @case('user-accounts')
                            @livewire('supplier.tabs.user-accounts.index', ['supplierId' => $supplier->id])
                        @break
                    @case('upload-image')
                            @livewire('upload-image.upload-image', ['imageId' => $supplier->id, 'model' => get_class($supplier)])
                        @break
                @endswitch
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(e) {
        renderStatesSelect();

        window.addEventListener('render-state-select', function() {
            renderStatesSelect();
        });

        function renderStatesSelect() {
            $('#state-select').select2({
                placeholder: 'Select a state',
                width: '200px',
            });

            $('#state-select').on('change', function(e) {
                @this.set('selectedState', e.target.value);
            });
        }
    });
</script>
