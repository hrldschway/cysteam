<div wire:poll="refresh">
    @if($forReviewBookingsCount > 0)
        <span class="label pulse label-md label-danger">
            <span class="position-relative">{{ formattedNumber($forReviewBookingsCount) }}</span>
            <span class="pulse-ring"></span>
        </span>
    @endif
</div>
