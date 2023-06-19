<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Chart Of Account
            </h3>
        </div>
    </div>

    <div class="card-body d-flex flex-col">
        <div class="col-md-12 d-flex p-0">
            <div class="col-md-6 h-100 d-flex flex-col justify-content-between p-0 pr-5">
                <div class="h-100">
                    <div class="mb-4">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-2">Account Type:</label>
                        <div wire:ignore>
                            @if($isChildLess)
                                <input value="{{ $parent->name }}" readonly
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            @else
                                <select wire:model.lazy="account_type" id="account-type" 
                                    @if ($childrenAccountTypes->isEmpty() && $accountTypeTab != 'All Accounts') disabled @endif 
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                    <option value="{{ null }}">Select account type</option>
                                    @switch($accountTypeTab)
                                        @case(App\Enums\AccountType::ASSETS)
                                            <optgroup label="Assets">
                                                @foreach ($childrenAccountTypes as $childrenAccountType)
                                                    <option value="{{ $childrenAccountType->id }}">{{ $childrenAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @break
                                        @case(App\Enums\AccountType::LIABILITIES)
                                            <optgroup label="Liabilities">
                                                @foreach ($childrenAccountTypes as $childrenAccountType)
                                                    <option value="{{ $childrenAccountType->id }}">{{ $childrenAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @break
                                        @case(App\Enums\AccountType::EQUITY)
                                            <optgroup label="Equity">
                                                @foreach ($childrenAccountTypes as $childrenAccountType)
                                                    <option value="{{ $childrenAccountType->id }}">{{ $childrenAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @break
                                        @case(App\Enums\AccountType::INCOME)
                                            <optgroup label="Equity">
                                                @foreach ($childrenAccountTypes as $childrenAccountType)
                                                    <option value="{{ $childrenAccountType->id }}">{{ $childrenAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @break
                                        @case(App\Enums\AccountType::EXPENSES)
                                            <optgroup label="Equity">
                                                @foreach ($childrenAccountTypes as $childrenAccountType)
                                                    <option value="{{ $childrenAccountType->id }}">{{ $childrenAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                        @break
                                        @default
                                            <optgroup label="Assets">
                                                @foreach ($assetParentAccountTypes as $assetParentAccountType)
                                                    <option value="{{ $assetParentAccountType->id }}">{{ $assetParentAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="Liabilities">
                                                @foreach ($liabilityParentAccountTypes as $liabilityParentAccountType)
                                                    <option value="{{ $liabilityParentAccountType->id }}">{{ $liabilityParentAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                            <optgroup label="Equity">
                                                @foreach ($equityParentAccountTypes as $equityParentAccountType)
                                                    <option value="{{ $equityParentAccountType->id }}">{{ $equityParentAccountType->name }}</option>
                                                @endforeach
                                            </optgroup>
                                    @endswitch
                                </select>
                            @endif
                        </div>
                        @error('account_type')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Name:
                        </label>
            
                        <input wire:model.lazy="name" type="text" placeholder="Enter name"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
                        @error('name')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">
                            Description:
                        </label>
            
                        <input wire:model.lazy="description" type="text" placeholder="Enter description (OPTIONAL)"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
                        @error('description')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="col-md-6 p-0 pl-5" style="border-left: 1px solid #eee">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Map View
                </label>
                <div wire:loading class="col-md-12">
                    <div class="h-100px w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-sm mr-8" role="status" aria-hidden="true"></span>
                        <span class="text-muted text-md">Loading...</span>
                    </div>
                </div>
                <div wire:loading.remove>
                    @if($account_type)
                        <div class="d-flex flex-col overflow-x-auto">
                            @foreach ($parents as $parent)
                                <a href="/chart-of-accounts/overview?accountTypeTab={{ $accountTypeTab }}&parentId={{ $parent->id }}" 
                                    class="d-flex align-items-center whitespace-no-wrap cursor-pointer" 
                                        style="margin-left: {{ $parent->number * 20 }}px;">
                                    <span class="text-dark-75 mr-2">{{ $parent->code }}</span>
                                    <span class="text-dark-75 font-weight-bold">{{ $parent->name }}</span>
                                </a>
                                @if($this->account_type == $parent->id)
                                    <span class="text-dark-50 whitespace-no-wrap" 
                                        style="margin-left: {{ $parent->number * 20 + 20 }}px;">
                                        Your new COA
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="bg-white-50 flex justify-end mt-10">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Creating...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Create</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderAccountTypesSelect();
    });

    function renderAccountTypesSelect() {
        $('#account-type').select2({
            placeholder: 'Select an account type.',
            width: "100%",
            // disabled: @this.loanPenalty.id ? true : false,
        });
        

        $('#account-type').on('change', function(e) {
            @this.set('account_type', e.target.value);
        });
    }
</script>