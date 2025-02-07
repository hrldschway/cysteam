<div wire:poll.15s="refresh">
    @if($forReviewBookingsCount > 0)
        <span class="label pulse label-md label-danger">
            <span class="position-relative">{{ formattedNumber($forReviewBookingsCount) }}</span>
            <span class="pulse-ring"></span>
        </span>
    @elseif($forReviewBookingsCount > 99)
        <span class="label pulse label-md label-danger">
            <span class="position-relative">99+</span>
            <span class="pulse-ring"></span>
        </span>
    @endif
</div>
