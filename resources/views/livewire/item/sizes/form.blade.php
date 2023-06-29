<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Attach Size
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-8">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Size</label>
            <div wire:ignore>
                <select wire:model.lazy="sizeId" id="size-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('sizeId')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        @if($itemSizes->isNotEmpty())
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-0">Existing Sizes</label>
                <table
                    class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline gutter-b">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>UOM</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($itemSizes as $size)
                            <tr>
                                <td>
                                    {{ $size->name }}
                                </td>
                                <td>
                                    {{ $size->unit_of_measurement }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @if (method_exists($itemSizes, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $itemSizes->links() }}
                </div>
            @endif
        @else
            <div class="w-100 d-flex justify-content-center mb-10">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-5x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                    <span class="text-lg text-dark mt-5">There are currently no attached sizes for this item.</span>
                </div>
            </div>
        @endif

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="attachSize" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="attachSize">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="attachSize" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="attachSize">Attaching...</span>
                    </div>
                    <span wire:loading.remove wire:target="attachSize">Attach</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderUsersSelect();
        
        function renderUsersSelect() {
            $('#size-select').select2({
                placeholder: 'Select size.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('items.itemSizes', $item->id) }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            $('#size-select').on('change', function(e) {
                @this.set('sizeId', e.target.value);
            });
        }
    });
</script>
