<div>
    <div class="position-relative">
        <div class="input-group input-group-sm input-group-solid" style="max-width: 200px">
            <input wire:model.debounce.500ms="quickSearch" type="text" class="form-control" id="kt_subheader_search_form" placeholder="Search for {{ config('modules.lending') ? 'borrowers' : 'customers' }}...">
            <div class="input-group-append">
                <span class="input-group-text">
                    <span wire:loading.remove wire:target="quickSearch" class="svg-icon">
                        <!--begin::Svg Icon | path:assets/media/svg/icons/General/Search.svg-->
                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"></rect>
                                <path d="M14.2928932,16.7071068 C13.9023689,16.3165825 13.9023689,15.6834175 14.2928932,15.2928932 C14.6834175,14.9023689 15.3165825,14.9023689 15.7071068,15.2928932 L19.7071068,19.2928932 C20.0976311,19.6834175 20.0976311,20.3165825 19.7071068,20.7071068 C19.3165825,21.0976311 18.6834175,21.0976311 18.2928932,20.7071068 L14.2928932,16.7071068 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                <path d="M11,16 C13.7614237,16 16,13.7614237 16,11 C16,8.23857625 13.7614237,6 11,6 C8.23857625,6 6,8.23857625 6,11 C6,13.7614237 8.23857625,16 11,16 Z M11,18 C7.13400675,18 4,14.8659932 4,11 C4,7.13400675 7.13400675,4 11,4 C14.8659932,4 18,7.13400675 18,11 C18,14.8659932 14.8659932,18 11,18 Z" fill="#000000" fill-rule="nonzero"></path>
                            </g>
                        </svg>
                        <!--end::Svg Icon-->
                    </span>
                    <!--<i class="flaticon2-search-1 icon-sm"></i>-->
                    <span wire:loading wire:target="quickSearch" class="spinner spinner-track spinner-muted spinner-sm mr-5" role="status" aria-hidden="true"></span>
                </span>
            </div>
        </div>
        @if($quickSearch && $customers->isNotEmpty())
            <div class="card position-absolute" style="top: 50px; right: 0">
                <div class="card-body">
                    <div class="font-size-sm text-primary font-weight-bolder text-uppercase mb-2">
                        {{ config('modules.lending') ? 'Borrowers' : 'Customers' }}
                    </div>
                    <div class="d-flex flex-col overflow-y-auto borrower-container" style="max-height: 300px">
                        @foreach ($customers as $customer)
                            <div wire:click="view({{ $customer->id }})" class="border-b border-dashed border-muted">
                                <div class="d-flex align-items-center flex-grow-1 cursor-pointer p-3 bg-hover-light my-1 rounded-sm">
                                    @if ($customer->file)
                                        <a href="{{ $customer->file->url }}" target="_blank"
                                            class="mr-2">
                                            <img src="{{ $customer->file->url }}" class="rounded-sm"
                                                alt="image"
                                                style="
                                                min-width: 44px;
                                                max-width:44px;
                                                min-height: 44px;
                                                max-height:44px;
                                                object-fit: cover;">
                                        </a>
                                    @else
                                        <div class="symbol symbol-45 symbol-light-primary mr-2">
                                            <div class="symbol-label text-md">
                                                {{ getNameInitials($customer->name) }}
                                            </div>
                                        </div>
                                    @endif
                                    <div class="d-flex flex-column ml-2">
                                        <a class="font-weight-bold text-dark-75">
                                            {{ $customer->name }}
                                        </a>
                                        @if (config('modules.lending') && $customer->borrower)
                                            <span class="font-size-sm font-weight-bold text-muted">
                                                {{ $customer->borrower->borrower_no }}
                                            </span>
                                        @else
                                            <span class="font-size-sm font-weight-bold text-muted">
                                                #{{ $customer->collection->id }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>  
                        @endforeach
                    </div>
                </div>
            </div>
        @else
            @if($quickSearch)
                <div class="card position-absolute" style="top: 50px; right: 0">
                    <div class="card-body">
                        No results found for <strong>"{{ $quickSearch }}"</strong>.
                    </div>
                </div>
            @endif
        @endif
    </div>
</div>

<style>
    .borrower-container {
        width: 250px;
    }
    .borrower-container::-webkit-scrollbar {
        width: 0 !important;
    }
</style>