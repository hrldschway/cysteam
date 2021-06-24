<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Optix\Media\HasMedia;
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
        'barangay_id',
        'customer_category_id',
        'municipality_id',
        'sub_inventory_id',
        'company',
        'contact_number',
        'credit_limit',
        'details',
        'email',
        'extension_name',
        'mode_of_payment',
        'personnel_name',
        'street',
        'tin',
        'payment_terms',
    ];

    protected $attributes = [
        'credit_limit' => 0,
    ];

    /**
     * Set the appended attributs
     *
     * @var array
     */
    protected $appends = [
        'name',
        'total_collection',
        'outstanding_balance',
        'last_payment_transaction',
    ];

    public function getNameAttribute()
    {
        $appendedName = $this->personnel_name 
            ? ' (' . $this->personnel_name . ')' 
            : null;
        
        if(env('DISTRIBUTOR_POS') == 1) {
            $appendedName = $this->extension_name
                ? ' (' . $this->extension_name . ')' 
                : null;
        }

        return $this->company . $appendedName;
    }

    // Todo: move to trait or use date range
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

    public function getOutstandingBalanceAttribute()
    {
        $outstandingBalance = 0;
        // $payment = 0;
        // foreach ($this->collections as $collection) {
        //     switch ($collection->collect_type) {
        //         case "App\Models\Cart":
        //             $outstandingBalance += $collection->collect->total_sales;
        //             break;
        //         case "App\Models\Debt":
        //             $outstandingBalance += $collection->collect->amount_due;
        //             break;
        //         case "App\Models\Payment":
        //             $payment += $collection->collect->amount;
        //             break;
        //     }
        // }

        // if ($payment > $outstandingBalance) {
        //     return $outstandingBalance = 0;
        // } else {
        //     return floatval($outstandingBalance - $payment);
        // }

        return $outstandingBalance;
    }

    /**
     * Get the total collection attribute.
     *
     * @return void
     */
    public function getTotalCollectionAttribute()
    {
        $payment = 0;
        // Todo: get only is_paid is 0
        // $collections = $this->collections()->where('collect_type', 'App\Models\Payment')->get();
        // foreach ($collections as $collection) {
        //     if ($collection->collect_type == "App\Models\Payment") {
        //         $payment += $collection->collect->amount;
        //     }
        // }
        return $payment;
    }

    /**
     * Get the last transaction date attribute.
     *
     * @return void
     */
    public function getLastPaymentTransactionAttribute()
    {
        // $collection = $this->collections()->where('collect_type', 'App\Models\Payment')->latest()->first();
        // return $collection ? [ "amount" => $collection->collect->amount, "created_at" => $collection->collect->created_at] : null;

        return 0;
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
                ->orWhere('street', 'LIKE', '%' . $searchQuery . '%')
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
     * Get the images of item.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of item.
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
    public function carts($search = '')
    {
        return $this->hasMany(Cart::class)
                ->where('reference_number', 'LIKE', '%' . $search . '%')
                ->orWhere('si_number', 'LIKE', '%' . $search . '%')
                ->orWhere('dr_number', 'LIKE', '%' . $search . '%');
    }

    public function customerCarts()
    {
        return $this->hasMany(Cart::class);
    }
    
    /**
     * Get the collections of the customer.
     *
     * @return void
     */
    public function collections()
    {
        return $this->hasMany(Collection::class);
    }

    // Todo: remove
    public function subInventory()
    {
        return $this->belongsTo(SubInventory::class);
    }

    public function debts()
    {
        return $this->hasMany(Debt::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function booking()
    {
        return $this->hasMany(Booking::class);
    }

    public function customerCategory()
    {
        return $this->belongsTo(CustomerCategory::class);
    }

    // Todo: di na ata need ito? kung connected ka na sa barangay malalaman mo na kung ano municipality nya
    public function municipality()
    {
        return $this->belongsTo(Municipality::class);
    }

    public function barangay()
    {
        return $this->belongsTo(Barangay::class);
    }
    
    public function pricing()
    {
        return $this->belongsTo(Pricing::class);
    }

    public function creditMemos()
    {
        return $this->hasMany(CreditMemo::class);
    }

    public function adjustment()
    {
        return $this->morphOne(Adjustment::class, 'partner');
    }

    public function deductions()
    {
        return $this->hasMany(Deduction::class);
    }

    public function wallet()
    {
        return $this->morphOne(Wallet::class, 'partner');
    }

    public function collection()
    {
        return $this->hasOne(Collection::class);
    }
}
