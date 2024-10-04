<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $paymentMethod }} Details
            </h3>
        </div>
        <div class="card-toolbar">
            @switch($paymentMethod)
                @case('GCash')
                    <img src="https://ucarecdn.com/5997fffd-8243-40d7-9f78-ec70edf462a6/" alt="Gcash logo" class="h-40px rounded-md">
                @break
                @case('Maya')
                    <img src="https://ucarecdn.com/7074e000-1a64-47c1-98bb-2d767e938222/" alt="Gcash logo" class="h-40px rounded-md">
                @break
                @case('UnionBank')
                    <img src="https://ucarecdn.com/ba148333-2add-4536-a99f-dedf56f946c1/" alt="Gcash logo" class="h-40px rounded-md">
                @break
                @case('Chinabank')
                    <img src="https://ucarecdn.com/09cf6bbc-b1ba-4938-ab4e-ab5a3b8e65a7/" alt="Chinabank logo" class="h-40px rounded-md" style="border: 1px solid #ddd">
                @break
            @endswitch
        </div>
    </div>
    <div class="card-body">
        
        @switch($paymentMethod)
            @case('GCash')
                <div class="w-100 d-flex flex-col align-items-center mb-8">
                    <div class="d-flex align-items-center mb-2">
                        <span class="text-dark-75 font-weight-bold mr-2">GCash Number:</span>
                        <span class="font-weight-bolder" style="color: #005CE5;">0909 194 8536</span>
                    </div>
                    <a href="https://ucarecdn.com/8f4e4717-3bf2-486d-816d-774f7c8dd357/" target="_blank">
                        <img src="https://ucarecdn.com/8f4e4717-3bf2-486d-816d-774f7c8dd357/" 
                            alt="GCASH QR CODE" class="h-400px">
                    </a>
                </div>
            @break
            @case('Maya')
                <div class="w-100 d-flex flex-col align-items-center mb-8">
                    <div class="d-flex align-items-center mb-2">
                        <span class="text-dark-75 font-weight-bold mr-2">Maya Number:</span>
                        <span class="font-weight-bolder" style="color: #00A652;">0909 194 8536</span>
                    </div>
                    <a href="https://ucarecdn.com/232bd249-57dd-4083-b5ba-86eb685ab86c/" target="_blank">
                        <img src="https://ucarecdn.com/232bd249-57dd-4083-b5ba-86eb685ab86c/" 
                            alt="MAYA QR CODE" class="h-400px">
                    </a>
                </div>
            @break
            @case('UnionBank')
                <div class="w-100 d-flex flex-col align-items-center mb-8">
                    <div class="d-flex align-items-center mb-2">
                        <span class="text-dark-75 font-weight-bold mr-2">Account Number:</span>
                        <span class="font-weight-bolder" style="color: #FB620F;">1093 2931 4909</span>
                    </div>
                    <a href="https://ucarecdn.com/996651f8-6ad3-42f1-a037-8caa80d75d14/" target="_blank" 
                        style="box-shadow: rgba(67, 71, 85, 0.27) 0px 0px 0.25em, rgba(90, 125, 188, 0.05) 0px 0.25em 1em;">
                        <img src="https://ucarecdn.com/996651f8-6ad3-42f1-a037-8caa80d75d14/" 
                            alt="UNIONBANK QR CODE" class="h-400px">
                    </a>
                </div>
            @break
            @case('Chinabank')
                <div class="d-flex flex-col mb-8">
                    <div class="d-flex flex-col p-3 border-b border-dashed border-muted mb-4">
                        <span class="text-sm font-bold text-dark-50">
                            Account Number:
                        </span>
                        <span class="font-bold">
                            118700008771
                        </span>
                    </div>
                    <div class="d-flex flex-col p-3 border-b border-dashed border-muted mb-4">
                        <span class="text-sm font-bold text-dark-50">
                            Account Name:
                        </span>
                        <span class="font-bold">
                            SprintyDigital IT Solutions
                        </span>
                    </div>
                    <div class="d-flex flex-col p-3 border-b border-dashed border-muted mb-4">
                        <span class="text-sm font-bold text-dark-50">
                            Bank:
                        </span>
                        <span class="font-bold">
                            Chinabank
                        </span>
                    </div>
                </div>
            @break
        @endswitch

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>
        </div>
    </div>
</div>