<?php

namespace App\Console\Commands\NetworkFlowOperation;

use App\Enums\CartPaymentType;
use App\Enums\CartState;
use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Enums\PaymentType;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\NetworkFlowOperation;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class GenerateRecord extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'network-flow-operation:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate a network flow operation record for different sources.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            $this->info('Searching for carts...');
            DB::beginTransaction();
            $instances = Cart::where('has_network_flow_operation', false)
                ->where('state', CartState::COMPLETED)->limit(50)
                    ->orderByDesc('id')->get();
            if ($instances->count()) {
                $bookingsProgressBar = $this->output->createProgressBar($instances->count());
                foreach ($instances as $instance) {
                    $this->generateBookingNFO($instance);
                    $this->generateCartNFO($instance);
                    if ((object_get($instance, 'payment_type') == CartPaymentType::CREDIT)) {
                        $this->generateDueDateNFO($instance);
                    }
                    $this->generateDeliveryScheduleNFO($instance);
                    $this->generateWarehouseNFO($instance);
                    $this->generatePickupNFO($instance);
                    $this->generateDeliveredNFO($instance);
                    $this->generateBadOrderNFO($instance);
                    $this->generateSalesReturnNFO($instance);
                    if (object_get($instance, 'payment_type') == CartPaymentType::CREDIT) {
                        $this->generateCounteringNFO($instance);
                        $this->generateCollectionNFO($instance);
                    }
                    $this->generateRemittanceNFO($instance);
                    $this->generateBankDepositNFO($instance);
                    $this->generateSystemVerificationNFO($instance);

                    $instance->has_network_flow_operation = true;
                    $instance->save();
                    $bookingsProgressBar->advance();
                }
                $bookingsProgressBar->finish();
                $this->newLine();
                $this->info('Network flow operations has been created for ' . $instances->count() . ' records.');
            } else {
                $this->info('All records have network flow operations.');
            }
            DB::commit();
        } catch (\Throwable $th) {
            dump($th);
            DB::rollBack();
        }
    }

    private function generateBookingNFO(Model $model)
    {
        if ($hasCartBookingNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::BOOKING)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::BOOKING,
                'state' => NetworkFlowOperationState::COMPLETED
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateCartNFO(Model $model)
    {
        if ($hasCartBookingNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::CART)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::CART,
                'state' => NetworkFlowOperationState::COMPLETED
            ]);
            $networkFlowOperation->save();

            $cart = Cart::find($model->id);
            $cart->nfo_state = NetworkFlowOperationType::CART;
            $cart->save();
        }
    }

    private function generateDueDateNFO(Model $model)
    {
        if (NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::DUE_DATE)
            ->doesntExist()
        ) {
            $hasDueDate = CollectionTransaction::where('source_id', $model->id)
                ->where('source_type', get_class($model))
                    ->whereNotNull('due_date_at')->exists();
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::DUE_DATE,
                'state' => $hasDueDate ? NetworkFlowOperationState::COMPLETED : NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();

            if ($networkFlowOperation->state == NetworkFlowOperationState::COMPLETED) {
                $cart = Cart::find($model->id);
                $cart->nfo_state = $networkFlowOperation->type;
                $cart->save();
            }
        }
    }

    private function generateDeliveryScheduleNFO(Model $model)
    {
        if ($hasDeliveryScheduleNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::DELIVERY_SCHEDULE)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::DELIVERY_SCHEDULE,
                'state' => $model->delivery_date ? NetworkFlowOperationState::COMPLETED : NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();

            if ($networkFlowOperation->state == NetworkFlowOperationState::COMPLETED) {
                $cart = Cart::find($model->id);
                $cart->nfo_state = $networkFlowOperation->type;
                $cart->save();
            }
        }
    }

    private function generateWarehouseNFO(Model $model)
    {
        if ($hasWarehouseNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::WAREHOUSE)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::WAREHOUSE,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generatePickupNFO(Model $model)
    {
        if ($hasPickupNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::PICKUP)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::PICKUP,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateDeliveredNFO(Model $model)
    {
        if ($hasDeliveredNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::DELIVERED)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::DELIVERED,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateBadOrderNFO(Model $model)
    {
        if ($hasBadOrderNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::BAD_ORDER)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::BAD_ORDER,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateSalesReturnNFO(Model $model)
    {
        if ($hasSalesReturnNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::SALES_RETURN)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::SALES_RETURN,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateCounteringNFO(Model $model)
    {
        if ($hasCounteringNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::COUNTERING)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::COUNTERING,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateCollectionNFO(Model $model)
    {
        if ($hasCollectionNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::COLLECTION)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::COLLECTION,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateRemittanceNFO(Model $model)
    {
        if ($hasRemittanceNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::REMITTANCE)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::REMITTANCE,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateBankDepositNFO(Model $model)
    {
        if ($hasBankDepositNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::BANK_DEPOSIT)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::BANK_DEPOSIT,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }

    private function generateSystemVerificationNFO(Model $model)
    {
        if ($hasSystemVerificationNFO = NetworkFlowOperation::where('source_id', $model->id)
            ->where('source_type', get_class($model))
            ->where('type', NetworkFlowOperationType::MATCH_POINT_VERIFICATION)
            ->doesntExist()
        ) {
            $networkFlowOperation = new NetworkFlowOperation([
                'source_id' => $model->id,
                'source_type' => get_class($model),
                'type' => NetworkFlowOperationType::MATCH_POINT_VERIFICATION,
                'state' => NetworkFlowOperationState::IN_PROGRESS
            ]);
            $networkFlowOperation->save();
        }
    }
}
