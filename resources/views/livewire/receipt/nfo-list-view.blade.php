<div>
    <div class="card card-custom p-5">
        @foreach ($states as $state)
            @livewire('receipt.nfo-receipts', ['state' => $state])
        @endforeach
    </div>
</div>
