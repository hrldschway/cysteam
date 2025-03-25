<div>
    @if($pendingChargesCount > 0 && $pendingChargesCount < 99)
        <span class="label pulse label-md label-danger">
            <span class="position-relative">{{ formattedNumber($pendingChargesCount) }}</span>
            <span class="pulse-ring"></span>
        </span>
    @elseif($pendingChargesCount > 99)
        <span class="label pulse label-md label-danger">
            <span class="position-relative">99+</span>
            <span class="pulse-ring"></span>
        </span>
    @endif
</div>
