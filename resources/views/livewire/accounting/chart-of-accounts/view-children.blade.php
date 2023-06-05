<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Child Accounts
            </h3>
        </div>
    </div>

    <div class="card-body d-flex flex-col">
        <div class="d-flex flex-col overflow-x-auto">
            <span class="text-primary">
                {{ $chartOfAccount->name }}
            </span>
            {!! $treeView !!}
        </div>

        <div class="bg-white-50 flex justify-end mt-10">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
        </div>
    </div>
</div>

<style>
    .treeview, .treeview ul {
        padding: 0;
        margin: 0;
        list-style: none;
    }

    .margin-left-5 {
        margin-left: 16px;
    }
    
    .treeview ul {
        background-color: white;
        margin-top: 4px;
    }
    
    .treeview .hitarea {
        height: 16px;
        width: 16px;
        margin-left: -16px;
        float: left;
        cursor: pointer;
    }
    
    .treeview li {
        margin: 0;
        padding: 3px 0pt 3px 0;
    }
    
    .treeview a.selected {
        background-color: #eee;
    }
    
    #treecontrol { margin: 1em 0; display: none; }
    
    .treeview .hover { color: red; cursor: pointer; }
    
    .treeview .placeholder {
        height: 16px;
        width: 16px;
        display: block;
    }
    
    .filetree li { padding: 3px 0 2px 16px; }
    .filetree span.folder, .filetree span.file { padding: 1px 0 1px 16px; display: block; }
</style>