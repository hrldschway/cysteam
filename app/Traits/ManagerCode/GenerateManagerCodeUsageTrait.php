<?php

namespace App\Traits\ManagerCode;

use App\Enums\ManagerCodeUsageType;
use App\Models\ManagerCode;
use App\Models\ManagerCodeUsage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

trait GenerateManagerCodeUsageTrait
{
    public function generateManagerCodeUsage(Model $model, ManagerCode $managerCode, $usageType)
    {
        try {
            DB::beginTransaction();

            if ($managerCode && $managerCode->id) {
                // Get model class name (e.g., "Item", "Order")
                $modelClass = class_basename($model);

                // Try to find a readable name or title for the record
                $modelName = $model->name ?? $model->title ?? $model->description ?? 'DR #' . $model->dr_number ?? 'SI #' . $model->si_number ?? 'record';
                $action = '';

                switch ($usageType) {
                    case ManagerCodeUsageType::CANCEL:
                        $action = 'cancelling';
                        break;
                    case ManagerCodeUsageType::DELETE:
                        $action = 'deleting';
                        break;
                    case ManagerCodeUsageType::SUSPEND:
                        $action = 'suspending';
                        break;
                    case ManagerCodeUsageType::RESTORE:
                        $action = 'restoring';
                        break;
                    default:
                        $action = 'updating';
                        break;
                }

                // Build a descriptive message
                $managerCodeUsageData = [
                    'manager_code_id' => $managerCode->id,
                    'user_id' => auth()->id(),
                    'action' => $usageType,
                    'description' => sprintf(
                        'Manager code used for ' . $action . ' %s %s (%s) with ID: %s',
                        $this->getIndefiniteArticle($modelClass),
                        Str::headline($modelClass),
                        ucfirst($modelName),
                        $model->id
                    ),
                ];

                // Mark the code as used
                $managerCode->update(['is_used' => true]);

                // Log the usage record
                ManagerCodeUsage::create($managerCodeUsageData);
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            // Optional: log the error for debugging
            // Log::error('Failed to generate manager code cancel usage', [
            //     'error' => $th->getMessage(),
            //     'model' => get_class($model),
            //     'manager_code_id' => $managerCode->id ?? null,
            // ]);
        }
    }

    public function getIndefiniteArticle(string $word): string
    {
        $word = trim($word);

        if ($word === '') {
            return 'a'; // default fallback
        }

        $firstLetter = strtoupper($word[0]);

        // Common exceptions where "a" is used even though the word starts with a vowel letter
        $exceptionsA = [
            'user', 'university', 'unit', 'unicorn', 'unique', 'european', 'one', 'once'
        ];

        // Common exceptions where "an" is used even though the word starts with a consonant letter
        $exceptionsAn = [
            'honest', 'hour', 'honor', 'heir'
        ];

        $lowerWord = strtolower($word);

        if (in_array($lowerWord, $exceptionsA)) {
            return 'a';
        }

        if (in_array($lowerWord, $exceptionsAn)) {
            return 'an';
        }

        // Default vowel rule
        $vowels = ['A', 'E', 'I', 'O', 'U'];
        return in_array($firstLetter, $vowels) ? 'an' : 'a';
    }
}