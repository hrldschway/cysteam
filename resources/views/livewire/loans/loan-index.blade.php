@if (isset($_GET['old_loan_list'])) 
    @include('livewire.loans.loan-list-old')
@else
    @include('livewire.loans.loan-list-new')
@endif