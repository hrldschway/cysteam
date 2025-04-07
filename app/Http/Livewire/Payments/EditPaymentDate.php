<?php

namespace App\Http\Livewire\Payments;

use App\Models\AmortizationSchedule;
use App\Models\CollectionTransaction;
use App\Models\Payment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class EditPaymentDate extends ModalComponent
{
  use LivewireAlert;

  public AmortizationSchedule $amortization;
  public $paymentDate;

  public function save()
  {
    try {
      DB::beginTransaction();
      $collectionTransactionPayment = CollectionTransaction::where(
        'reference_id',
        $collectionTransactionId = CollectionTransaction::select('id')
          ->where('source_type', AmortizationSchedule::class)
          ->where('source_id', $this->amortization->id)
          ->pluck('id')->first()
      )->first();

      $payment = Payment::find($collectionTransactionPayment->source_id);

      $paymentDate = Carbon::parse($this->paymentDate)->format('Y-m-d');

      $collectionTransactionPayment->due_date_at = $paymentDate;
      $collectionTransactionPayment->save();

      $payment->date = $paymentDate;
      $payment->save();
      DB::commit();

      $this->emitTo('loans.payment-history', 'refresh');
      $this->closeModal();
      $this->alert('success', '', [
        'position' => 'center',
        'timer' => 3000,
        'toast' => false,
        'text' => 'The payment date was updated.',
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
    }
  }

  public function mount($amortizationId)
  {
    $this->amortization = AmortizationSchedule::find($amortizationId);
    $this->paymentDate = Carbon::parse(CollectionTransaction::select('due_date_at')
      ->where(
        'reference_id',
        $collectionTransactionId = CollectionTransaction::select('id')
          ->where('source_type', AmortizationSchedule::class)
          ->where('source_id', $this->amortization->id)
          ->pluck('id')->first()
      )->pluck('due_date_at')->first())->format('m/d/Y');
  }

  public function render()
  {
    return view('livewire.payments.edit-payment-date');
  }
}
