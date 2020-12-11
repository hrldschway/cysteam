<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
use Akaunting\Money\Money;
use Illuminate\Support\Carbon;

class Customer extends Model
{
    use HasFactory, HasMedia;

    /**
     * Set the fillable columns.
     *
     * @var array
     */
    protected $fillable = [
        'personnel_name',
        'company',
        'details',
        'address',
        'contact_number',
        'email',
        'tin',
        'mode_of_payment',
        'credit_limit',
        'municipality_id'
    ];

    /**
     * Set the appended attributs
     *
     * @var array
     */
    protected $appends = [
        'discount'
    ];

    /**
     * Get the sum of discount of customer.
     *
     * @return void
     */
    public function getDiscountAttribute($filter = null)
    {
        $total = 0;

        switch(request()->filter) {
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('discount');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('discount');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('discount');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('discount');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=' , request()->start)
                    ->whereDate('created_at', '<=' , request()->end)->sum('discount');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('discount');
                break;
        }


        return $total;
    }

     /**
     * Local scope for filtering customer by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
    public function scopeFilterByDate($query, $filter = null)
    {
        switch($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->where('created_at', Carbon::yesterday());
                break;
            case "last7days":
                $query->whereDate('created_at', '>=', Carbon::now()->subDays(7));
                break;
            case "thismonth":
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;
            case "lastmonth":
                $query->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                      ->whereYear('created_at', Carbon::now()->subMonth(1)->year);
                break;
            case "range":
                $query->whereDate('created_at', '>=' , request()->start)
                      ->whereDate('created_at', '<=' , request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    /**
     * Accessor for credit limit attribute.
     *
     * @return void
     */
    public function getCreditLimitAttribute($value)
    {
        if ($this->mode_of_payment == 'Credit') {
            if((strpos(request()->route()->getName(), 'index') !== false) || (strpos(request()->route()->getName(), 'show') !== false)) {
                return Money::PHP($value ?? 0)->format();
            }

            return $value;
        } else {
            return false;
        }
    }

    /**
     * The purchase orders that belong to customer
     *
     * @param  string $searchQuery
     * @return void
     */
    public function purchaseOrders($searchQuery = '')
    {
        return $this->belongsToMany(PurchaseOrder::class)
            ->withTimestamps()
            ->where(function ($query) use ($searchQuery) {
                $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('description', 'LIKE', '%' . $searchQuery . '%')
                    ->orWhere('state', 'LIKE', '%' . $searchQuery . '%');
            });
    }

    /**
     * Local scope for searching customers.
     *
     * @param $query
     * @param string $searchQuery
     * @return void
     */
    public function scopeSearchCustomers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('personnel_name', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('company', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('details', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('address', 'LIKE', '%' . $searchQuery . '%')
                ->orWhere('contact_number', $searchQuery)
                ->orWhere('email', $searchQuery);
        });
    }

    /**
     * Register thumbnails media group.
     *
     * @return void
     */
    public function registerMediaGroups()
    {
        $this->addMediaGroup('thumbnails')->performConversions('thumbnail');
    }

    /**
     * Get the images of medicine.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of medicine.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

     /**
     * Get the carts of the customer.
     *
     * @return void
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }
}
