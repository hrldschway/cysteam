<?php

namespace App\Http\Livewire\PayableVouchers;

use App\Models\PayableVoucher;
use App\Traits\CustomWithPagination;
use Illuminate\Support\Arr;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;

class Index extends Component
{
    use LivewireAlert, CustomWithPagination;

    protected $paginationTheme = 'bootstrap';
    protected $queryString = [
        'search' => ['except' => '']
    ];

    public $search;

    public function getListeners()
    {
        return [
            'refresh' => '$refresh',
            'assignPreparedByToYourself',
            'assignReviewedByToYourself',
            'assignApprovedByToYourself',
            'deletePayableVoucher'
        ];
    }

    public function assignPreparedBy(PayableVoucher $payableVoucher)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Assign Yourself',
            'text' => 'Are you sure you want to assign yourself as \'Prepared By\' user?',
            'showConfirmButton' => true,
            'onConfirmed' => 'assignPreparedByToYourself',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'reverseButtons' => true,
            'data' => ['payableVoucher' => $payableVoucher->id]
        ]);
    }

    public function assignPreparedByToYourself($data)
    {
        $payableVoucher = PayableVoucher::find(Arr::get($data, 'data.payableVoucher'));
        $payableVoucher->prepared_by = auth()->user()->id;
        $payableVoucher->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Successfully assigned yourself as the \'Prepared By\' user.',
        ]);
    }

    public function assignReviewedBy(PayableVoucher $payableVoucher)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Assign Yourself',
            'text' => 'Are you sure you want to assign yourself as \'Reviewed By\' user?',
            'showConfirmButton' => true,
            'onConfirmed' => 'assignReviewedByToYourself',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'reverseButtons' => true,
            'data' => ['payableVoucher' => $payableVoucher->id]
        ]);
    }

    public function assignReviewedByToYourself($data)
    {
        $payableVoucher = PayableVoucher::find(Arr::get($data, 'data.payableVoucher'));
        $payableVoucher->reviewed_by = auth()->user()->id;
        $payableVoucher->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Successfully assigned yourself as the \'Reviewed By\' user.',
        ]);
    }

    public function assignApprovedBy(PayableVoucher $payableVoucher)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Assign Yourself',
            'text' => 'Are you sure you want to assign yourself as \'Approved By\' user?',
            'showConfirmButton' => true,
            'onConfirmed' => 'assignApprovedByToYourself',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Continue',
            'reverseButtons' => true,
            'data' => ['payableVoucher' => $payableVoucher->id]
        ]);
    }

    public function assignApprovedByToYourself($data)
    {
        $payableVoucher = PayableVoucher::find(Arr::get($data, 'data.payableVoucher'));
        $payableVoucher->approved_by = auth()->user()->id;
        $payableVoucher->save();

        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Successfully assigned yourself as the \'Approved By\' user.',
        ]);
    }

    public function delete(PayableVoucher $payableVoucher)
    {
        $this->alert('warning', '', [
            'position' => 'center',
            'timer' => null,
            'toast' => false,
            'title' => 'Delete Payable Voucher',
            'text' => 'Are you sure you want to do this?',
            'showConfirmButton' => true,
            'onConfirmed' => 'deletePayableVoucher',
            'showCancelButton' => true,
            'onDismissed' => '',
            'confirmButtonText' => 'Delete',
            'reverseButtons' => true,
            'data' => ['payableVoucher' => $payableVoucher->id]
        ]);
    }

    public function deletePayableVoucher($data)
    {
        if ($payableVoucher = PayableVoucher::find(Arr::get($data, 'data.payableVoucher'))) {
            $payableVoucher->delete();

            foreach ($payableVoucher->payableVoucherTransactions as $payableVoucherTransaction) {
                $payableVoucherTransaction->delete();
            }

            foreach ($payableVoucher->files as $files) {
                $files->delete();
            }

            $this->alert('success', '', [
                'position' => 'center',
                'timer' => 3000,
                'toast' => false,
                'text' => 'The payable voucher has been deleted.',
            ]);
        }
    }

    public function render()
    {
        $payableVouchers = PayableVoucher::searchPayableVouchers($this->search)
            ->orderByDesc('id')->paginate();

        return view('livewire.payable-vouchers.index', compact('payableVouchers'));
    }
}
