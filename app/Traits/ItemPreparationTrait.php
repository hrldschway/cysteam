<?php

namespace App\Traits;

use App\Models\ItemPreparation;
use Illuminate\Database\Eloquent\Model;

trait ItemPreparationTrait
{
    public function itemPreparation(Model $model)
    {
        $itemPreparation = new ItemPreparation();
        $itemPreparation->source_id = $model->id;
        $itemPreparation->source_type = get_class($model);
        $itemPreparation->is_done = false;
        $itemPreparation->save();
    }
}