<?php

namespace App\Rules\Sizes;

use App\Models\Size;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Contracts\Validation\Rule;

class Quantity implements Rule
{
    public $invalidSize = false;
    
    public $isPiece;
    
    public Model $model;

    public function __construct(Model $model, $isPiece = false)
    {
        $this->model = $model;
        $this->isPiece = $isPiece;
    }

    public function passes($attribute, $value)
    {
        $quantity = (float) preg_replace("/[^0-9.]/", "", $value);

        if($this->isPiece) {
            return $quantity <= $this->model->quantity_by_piece;
        } else {
            $sizeId = Str::of($attribute)->after('.');

            $size = $this->model->sizes()->where('sizes.id', $sizeId)->first();

            if(!$size) {
                $this->invalidSize = true;
                
                return false;
            }
            
            return $quantity <= $size->total_quantity;
        }
    }

    public function message()
    {
        if($this->invalidSize) {
            return 'The selected size is not valid.';
        }

        return 'The adjust quantity exceeded the available quantity.';
    }
}
