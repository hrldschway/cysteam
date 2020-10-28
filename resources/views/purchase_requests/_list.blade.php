{{-- Purchase Requests Items table --}}
@if($state == 'Approved')
    <x-items-table 
        :items="$purchaseRequests"
        :modelName="'PurchaseRequest'"
        :columns="['name', 'description', 'state']"
        :actionLinks="['show']"
        :appendedRequests="['state' => $state]"
    />
@else
    <x-items-table 
        :items="$purchaseRequests"
        :modelName="'PurchaseRequest'"
        :columns="['name', 'description', 'state']"
        :actionLinks="['show', 'edit', 'destroy']"
        :appendedRequests="['state' => $state]"
    />
@endif
{{-- Purchase Requests Items table --}}