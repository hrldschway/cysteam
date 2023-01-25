<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($loanGuarantorId)
                    Edit
                @else
                    Add
                @endif Guarantor
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Name
                </label>
                <input wire:model.lazy="loanGuarantor.name" type="input" autofocus="true"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.name')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Street
                </label>
                <input wire:model.lazy="loanGuarantor.street" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.street')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    City
                </label>
                <input wire:model.lazy="loanGuarantor.city" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.city')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Province
                </label>
                <input wire:model.lazy="loanGuarantor.province" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.province')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Contact No.
                </label>
                <input wire:model.lazy="loanGuarantor.contact_no" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.contact_no')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Email
                </label>
                <input wire:model.lazy="loanGuarantor.email" type="email"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.email')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Relationship
                </label>
                <input wire:model.lazy="loanGuarantor.relationship" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.relationship')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Guarantor Employer
                </label>
                <input wire:model.lazy="loanGuarantor.guarantor_employer" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.guarantor_employer')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Guarantor Employer No.
                </label>
                <input wire:model.lazy="loanGuarantor.guarantor_employer_number" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.guarantor_employer_number')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">
                    Form of Guarantee
                </label>
                <input wire:model.lazy="loanGuarantor.form_of_guarantee" type="input"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                @error('loanGuarantor.form_of_guarantee')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="saveLoanGuarantor()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>
