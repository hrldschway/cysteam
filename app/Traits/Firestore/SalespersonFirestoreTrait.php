<?php

namespace App\Traits\Firestore;

use App\Models\CustomerSalesperson;
use App\Models\Salesperson;
use App\Models\SalespersonItem;
use App\Models\SyncFirestore;
use App\Models\User;
use Illuminate\Support\Facades\DB;

trait SalespersonFirestoreTrait
{
    protected function mapSalespersonAttributes(Salesperson $salesperson)
    {
        return [
            'id' => ['integerValue' => $salesperson->id],
            'user_id' => ['integerValue' => object_get($salesperson, 'user_id', 0)],
            'name' => [
                'stringValue' => User::select('name')
                    ->where('id', $salesperson->user_id)
                    ->pluck('name')->first() ?? ''
            ],
            'description' => ['stringValue' => object_get($salesperson, 'description', '')]
        ];
    }

    protected function patchSalespersonInFirestore(Salesperson $salesperson, string $path)
    {
        $salespersonFirestoreData = $this->mapSalespersonAttributes($salesperson);
        $this->firebaseService->patchDocument($path, $salesperson->id, $salespersonFirestoreData);
    }

    protected function deleteSalespersonInFirestore(Salesperson $salesperson, string $path)
    {
        $this->firebaseService->deleteDocument($path, $salesperson->id);
    }

    public function getSourceSalesperson(SyncFirestore $syncFirestore)
    {
        switch ($syncFirestore->source_type) {
            case SalespersonItem::class:
                return Salesperson::find($syncFirestore->source->salesperson_id);
                break;
            case Salesperson::class:
                return $syncFirestore->source;
                break;
            case CustomerSalesperson::class:
                return Salesperson::find($syncFirestore->source->salesperson_id);
                break;
        }
    }

    public function syncSalespersonInFirestore(SyncFirestore $syncFirestore, string $path)
    {
        if (!$path) {
            return;
        }
        try {
            DB::beginTransaction();
            $sourceSalesperson = $this->getSourceSalesperson($syncFirestore);
            if ($syncFirestore->event === 'create' || $syncFirestore->event === 'update') {
                $this->patchSalespersonInFirestore($sourceSalesperson, $path);
            } else {
                $this->deleteSalespersonInFirestore($sourceSalesperson, $path);
            }
            $syncFirestore->is_sync = true;
            $syncFirestore->save();
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw ($e);
        }
    }
}
