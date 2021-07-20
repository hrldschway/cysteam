<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Models\Delivery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Passport\HasApiTokens;
use Optix\Media\HasMedia;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasMedia;
    use HasFactory;
    use HasProfilePhoto;
    use HasMedia;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array
     */
    protected $appends = [
        'profile_photo_url',
        'total_sales',
        'vatable_sales',
        'vat_amount',
        'gross_profit',
        'cost_of_sales',
        'salesperson_total_sales',
        'salesperson_vatable_sales',
        'salesperson_vat_amount',
        'salesperson_gross_profit',
        'salesperson_cost_of_sales',
    ];

    /**
     * Get the inventories for the user.
     *
     * @return void
     */
    public function inventories()
    {
        return $this->hasMany(Inventory::class);
    }

    public function expiredInventories()
    {
        return $this->hasMany(ExpiredInventory::class);
    }

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Check if user has specified role.
     *
     * @param  UserRole $role
     * @return bool
     */
    public function isRole($role)
    {
        return $this->roles()->where('name', $role->value)->exists();
    }

    /**
     * Check if user is super admin.
     *
     * @return bool
     */
    public function isSuperAdmin()
    {
        return $this->isRole(UserRole::SUPER_ADMIN());
    }
    
    /**
     * Check if user is manager.
     *
     * @return bool
     */
    public function isManager()
    {
        return $this->isRole(UserRole::MANAGER());
    }

    /**
     * Check if user is admin.
     *
     * @return bool
     */
    public function isAdmin()
    {
        return $this->isRole(UserRole::ADMIN());
    }

    /**
     * Check if user is cashier.
     *
     * @return bool
     */
    public function isCashier()
    {
        return $this->isRole(UserRole::CASHIER());
    }

    public function isPurchaser()
    {
        return $this->isRole(UserRole::PURCHASER());
    }

    public function isAccountant()
    {
        return $this->isRole(UserRole::ACCOUNTANT());
    }

    /**
     * Get the documents of user.
     *
     * @return void
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the carts of the user.
     *
     * @return void
     */
    public function carts($searchQuery = '')
    {
        return $this->hasMany(Cart::class)->where('reference_number', 'LIKE', '%' . $searchQuery . '%');
    }

    public function cartDriven()
    {
        return $this->hasMany(Cart::class, 'driver_id');
    }

    public function sales()
    {
        return $this->hasMany(Cart::class, 'salesman_id');
    }
    /**
     * Get the inventories for the user.
     *
     * @return void
     */
    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    /**
     * Local scope for searching suppliers.
     *
     * @param  $query
     * @param  string $searchQuery
     * @return void
     */
    public function scopeSearchUsers($query, $searchQuery = '')
    {
        return $query->where(function ($query) use ($searchQuery) {
            $query->where('name', 'LIKE', '%' . $searchQuery . '%')
                            ->orWhere('email', 'LIKE', '%' . $searchQuery . '%');
        });
    }

    /**
     * Get the purchase request associated with the user.
     *
     * @return void
     */
    public function purchaseRequest()
    {
        return $this->hasOne(PurchaseRequest::class);
    }

    /**
     * Local scope for filtering users by date.
     *
     * @param object $query
     * @param string $filter
     * @return void
     */
    public function scopeFilterByDate($query, $filter = null)
    {
        switch ($filter) {
            case "today":
                $query->whereDate('created_at', Carbon::now());
                break;
            case "yesterday":
                $query->whereDate('created_at', Carbon::yesterday());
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
                $query->whereDate('created_at', '>=', request()->start)
                      ->whereDate('created_at', '<=', request()->end);
                break;
            default:
                $query->whereDate('created_at', Carbon::now());
                break;
        }
    }

    /**
     * Get the sum of totals sales of carts the employee sold.
     *
     * @return void
     */
    public function getTotalSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('total_sales');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('total_sales');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('total_sales');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('total_sales');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('total_sales');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of vatable sales of carts the employee sold.
     *
     * @return void
     */
    public function getVatableSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('vatable_sales');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('vatable_sales');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('vatable_sales');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('vatable_sales');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vatable_sales');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of vat amount of carts the employee amounted.
     *
     * @return void
     */
    public function getVatAmountAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('vat_amount');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('vat_amount');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('vat_amount');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('vat_amount');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vat_amount');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of gross profit of carts the employee profited.
     *
     * @return void
     */
    public function getGrossProfitAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('gross_profit');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('gross_profit');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('gross_profit');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('gross_profit');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of cost of sales of carts the employee costed.
     *
     * @return void
     */
    public function getCostOfSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
            case "yesterday":
                    $total = $this->carts()->whereDate('created_at', Carbon::yesterday())->sum('cost_of_sales');
                break;
            case "last7days":
                    $total = $this->carts()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('cost_of_sales');
                break;
            case "thismonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('cost_of_sales');
                break;
            case "lastmonth":
                    $total = $this->carts()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('cost_of_sales');
                break;
            case "range":
                    $total = $this->carts()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                    $total = $this->carts()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
        }

        return $total;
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
     * Get the images of user.
     *
     * @return void
     */
    public function images()
    {
        return $this->getMedia('images');
    }

    /**
     * Get the thumbnails of user.
     *
     * @return void
     */
    public function thumbnails()
    {
        return $this->getMedia('thumbnails');
    }

    public function profilePhoto()
    {
        return $this->getMedia('profile-photo');
    }

    public function receiveNotifications()
    {
        return $this->hasMany(ReceiveNotification::class);
    }

    public function delivery()
    {
        return $this->hasMany(Delivery::class);
    }

    public function truckings()
    {
        return $this->belongsToMany(Trucking::class, 'agents')->withPivot('job_description');
    }

    public function inventoryAdjustments()
    {
        return $this->hasMany(InventoryAdjustment::class);
    }

    public function generalInventories()
    {
        return $this->hasMany(GeneralInventory::class);
    }

    public function endingInventories()
    {
        return $this->hasMany(endingInventory::class);
    }

    public function receiptEntryInventories()
    {
        return $this->hasMany(ReceiptEntryInventory::class);
    }

    /**
     * Get the sum of totals sales of carts the salesperson sold.
     *
     * @return void
     */
    public function getSalespersonTotalSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
            case "yesterday":
                    $total = $this->sales()->whereDate('created_at', Carbon::yesterday())->sum('total_sales');
                break;
            case "last7days":
                    $total = $this->sales()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('total_sales');
                break;
            case "thismonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('total_sales');
                break;
            case "lastmonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('total_sales');
                break;
            case "range":
                    $total = $this->sales()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('total_sales');
                break;
            default:
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('total_sales');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of vatable sales of carts the salesperson sold.
     *
     * @return void
     */
    public function getSalespersonVatableSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
            case "yesterday":
                    $total = $this->sales()->whereDate('created_at', Carbon::yesterday())->sum('vatable_sales');
                break;
            case "last7days":
                    $total = $this->sales()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('vatable_sales');
                break;
            case "thismonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('vatable_sales');
                break;
            case "lastmonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('vatable_sales');
                break;
            case "range":
                    $total = $this->sales()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vatable_sales');
                break;
            default:
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('vatable_sales');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of vat amount of carts the salesperson amounted.
     *
     * @return void
     */
    public function getSalespersonVatAmountAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
            case "yesterday":
                    $total = $this->sales()->whereDate('created_at', Carbon::yesterday())->sum('vat_amount');
                break;
            case "last7days":
                    $total = $this->sales()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('vat_amount');
                break;
            case "thismonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('vat_amount');
                break;
            case "lastmonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('vat_amount');
                break;
            case "range":
                    $total = $this->sales()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('vat_amount');
                break;
            default:
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('vat_amount');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of gross profit of carts the salesperson profited.
     *
     * @return void
     */
    public function getSalespersonGrossProfitAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
            case "yesterday":
                    $total = $this->sales()->whereDate('created_at', Carbon::yesterday())->sum('gross_profit');
                break;
            case "last7days":
                    $total = $this->sales()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('gross_profit');
                break;
            case "thismonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('gross_profit');
                break;
            case "lastmonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('gross_profit');
                break;
            case "range":
                    $total = $this->sales()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('gross_profit');
                break;
            default:
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('gross_profit');
                break;
        }

        return $total;
    }

    /**
     * Get the sum of cost of sales of carts the salesperson costed.
     *
     * @return void
     */
    public function getSalespersonCostOfSalesAttribute($filter = null)
    {
        $total = 0;

        switch (request()->filter) {
            case "today":
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
            case "yesterday":
                    $total = $this->sales()->whereDate('created_at', Carbon::yesterday())->sum('cost_of_sales');
                break;
            case "last7days":
                    $total = $this->sales()->whereDate('created_at', '>=', Carbon::now()->subDays(7))->sum('cost_of_sales');
                break;
            case "thismonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->month)
                                        ->whereYear('created_at', Carbon::now()->year)->sum('cost_of_sales');
                break;
            case "lastmonth":
                    $total = $this->sales()->whereMonth('created_at', Carbon::now()->subMonth(1)->month)
                    ->whereYear('created_at', Carbon::now()->subMonth(1)->year)->sum('cost_of_sales');
                break;
            case "range":
                    $total = $this->sales()->whereDate('created_at', '>=', request()->start)
                    ->whereDate('created_at', '<=', request()->end)->sum('cost_of_sales');
                break;
            default:
                    $total = $this->sales()->whereDate('created_at', Carbon::now())->sum('cost_of_sales');
                break;
        }

        return $total;
    }

    public function disbursements()
    {
        return $this->hasMany(Disbursement::class);
    }
}
