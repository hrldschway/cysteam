<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Customers
            </h3>
        </div>

        <div class="card-toolbar">
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                <x-jet-button wire:click="openAttachModal">
                    <i class="icon-md la la-plus text-white mr-2"></i> Attach Customer
                </x-jet-button>
            @endif

            <x-jet-dialog-modal wire:model="isModal">
                <x-slot name="title">
                    Attach Customer
                </x-slot>
                <x-slot name="content">
                    @include('livewire.salespersons.customers.form')
                </x-slot>
            </x-jet-dialog-modal>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <div class="form-group mb-0">
                    <div class="input-group">
                        <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..."/>
                        <div class="input-group-append">
                            <button class="btn btn-secondary" type="submit">Search</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if($customers->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                            <thead>
                                <th>Name</th>
                                <th class="text-right"></th>
                            </thead>

                            <tbody>
                                @foreach($customers as $customer)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($customer->file)
                                                    <a href="{{ $customer->file->url }}" target="_blank" class="img-thumbnail mr-3">
                                                        <img src="{{ $customer->file->url }}" class="rounded-sm" alt="image" style="
                                                            min-width: 40px;
                                                            max-width:40px;
                                                            min-height: 40px;
                                                            max-height:40px;
                                                            object-fit: cover;">
                                                    </a> 
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success mr-3">
                                                        <div class="symbol-label text-md">
                                                            @switch(1)
                                                                @case(env('LENDING'))
                                                                    {{ getNameInitials($customer->name) }}
                                                                    @break
                                                                @case(env('RETAIL'))
                                                                    {{ getNameInitials($customer->name) }}
                                                                    @break
                                                                @default
                                                                    {{ getNameInitials($customer->personnel_name) }}
                                                            @endswitch
                                                        </div>
                                                    </div>
                                                @endif
                                                
                                                <a href="{{ route('customers.show', $customer->id) }}" target="_blank" class="d-flex flex-col line-height-md d-block font-weight-bold">
                                                    <span class="text-primary text-sm">{{ $customer->company }}</span>
                                                    <span class="text-muted text-md">{{ $customer->personnel_name }}</span>
                                                </a>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            @if(auth()->user()->hasAnyRole(['Super Admin', 'Manager']))
                                                <a wire:click="detachCustomer({{ $customer->id }})"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Delete customer group">
                                                    <span class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\General\Trash.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($customers, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $customers->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>