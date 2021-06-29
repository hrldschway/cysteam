<?php

namespace App\Rules\Sizes;

use App\Models\Size;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Contracts\Validation\Rule;

class Quantity implements Rule
{
    public $isPiece;

    public Model $model;

    public function __construct(Model $model, $isPiece = false)
    {
        $this->model = $model;
        $this->isPiece = $isPiece;
    }

    public function passes($attribute, $value)
    {
        if($this->isPiece) {
            return (float) $value <= $this->model->quantity_by_piece;
        } else {
            $sizeId = Str::of($attribute)->after('.');

            $size = $this->model->sizes()->where('sizes.id', $sizeId)->first();
            
            $quantity = (float) preg_replace("/[^0-9.]/", "", $value);

            return $quantity <= $size->total_quantity;
        }
    }

    public function message()
    {
        return 'The adjust quantity has exceeded the maximum allowed quantity.';
    }
}
