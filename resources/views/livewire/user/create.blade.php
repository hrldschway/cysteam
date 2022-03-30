<div class="flex justify-center text-center py-5 overflow-y-auto">
    <div class="inline-block align-bottom bg-white text-left overflow-hidden w-full sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white mb-5">
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Name" wire:model.lazy="name">
                @error('name') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="exampleFormControlInput1" placeholder="Enter Email" wire:model.lazy="email">
                @error('email') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>

            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <div class="d-flex items-center">
                    <input type="password"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                    id="password-field" placeholder="Enter Password" wire:model.lazy="password">
                    <span toggle="#password-field" class="la la-eye text-xl ml-2 toggle-password" style="cursor:pointer"></span>
                </div>
                @error('password') <span class="text-red-500">{{ $message }}</span>@enderror
            </div>
        </div>
        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="closeCreateModal()" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="store()" type="button"
                    class="inline-flex justify-center w-full rounded-md border-transparent text-md bg-blue-500 px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Save
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(".toggle-password").click(function() {
      $(this).toggleClass("la-eye la-eye-slash");
      var input = $($(this).attr("toggle"));
      if (input.attr("type") == "password") {
        input.attr("type", "text");
      } else {
        input.attr("type", "password");
      }
    });    
</script>