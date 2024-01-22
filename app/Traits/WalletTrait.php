<?php

namespace App\Traits;

use App\Models\Wallet;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;
use App\Enums\WalletTransactionType;
use Illuminate\Database\Eloquent\Model;
use Throwable;
use Illuminate\Support\Facades\Log;

trait WalletTrait
{
    public function transaction(Model $model, Model $partner, WalletTransactionType $type, $amount = 0)
    {
        try {
            DB::beginTransaction();
                $wallet = Wallet::where('partner_id', $partner->id)->where('partner_type', get_class($partner))->first();

                if (!$wallet) {
                    $wallet = new Wallet;
                    $wallet->partner_id = $partner->id;
                    $wallet->partner_type = get_class($partner);
                    $wallet->save();
                }

                $walletTransaction = new WalletTransaction;

                $walletTransaction->wallet_id = $wallet->id;
                $walletTransaction->source_id = $model->id;
                $walletTransaction->source_type = get_class($model);
                $walletTransaction->amount = $amount <> 0 ? $amount : $model->amount;
                $walletTransaction->type = $type;

                if ($walletTransaction->type != WalletTransactionType::LESS) {
                    $walletTransaction->remaining_amount = $walletTransaction->amount;
                }
                
                $walletTransaction->save();

                $fund = WalletTransaction::where('wallet_id', $wallet->id)->where('type', WalletTransactionType::FUND)->get();
                $less = WalletTransaction::where('wallet_id', $wallet->id)->where('type', WalletTransactionType::LESS)->whereDoesntHave('payment')->get();

                $wallet->balance = $fund->sum('amount') - $less->sum('amount');
                $wallet->update();
            DB::commit();
        } catch (Throwable $e) {
            DB::rollback();
            Log::info($e);
        }
    }
}
