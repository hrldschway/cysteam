<?php

namespace App\Models;

use App\Models\Delivery;
use Alexmg86\LaravelSubQuery\Traits\LaravelSubQueryTrait;
use App\Models\Presenters\UserPresenter;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Passport\HasApiTokens;
use Optix\Media\HasMedia;
use Spatie\Permission\Traits\HasRoles;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class User extends Authenticatable
{
    use UserPresenter;
    use HasApiTokens;
    use HasMedia;
    use HasFactory;
    use HasProfilePhoto;
    use HasMedia;
    use LaravelSubQueryTrait;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use SoftDeletes;
    use HasRoles;
    use Loggable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_suspended',
        'allow_multiple_device',
        'use_cost_of_sales'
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
        'active_user_device',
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
        return $this->hasMany(Cart::class, 'salesperson_id');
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
     * Get the purchase request associated with the user.
     *
     * @return void
     */
    public function purchaseRequest()
    {
        return $this->hasOne(PurchaseRequest::class);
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

    public function disbursements()
    {
        return $this->hasMany(Disbursement::class);
    }

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

    public function cancelTransactions()
    {
        return $this->hasMany(CancelTransaction::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class);
    }

    public function team()
    {
        return $this->belongsToMany(Team::class);
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class);
    }

    public function notServedItems()
    {
        return $this->hasMany(NotServedItem::class);
    }

    public function userDevices()
    {
        return $this->hasMany(UserDevice::class);
    }

    public function accessTokens()
    {
        return $this->hasMany(AccessToken::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function loanPenalties()
    {
        return $this->hasMany(LoanPenalty::class);
    }

    public function file()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function salesperson()
    {
        return $this->hasOne(Salesperson::class);
    }

    public function employeeCommissions()
    {
        return $this->hasMany(EmployeeCommission::class);
    }

    public function payableVouchers()
    {
        return $this->hasMany(PayableVoucher::class);
    }

    public function payableVoucherTransactions()
    {
        return $this->hasMany(PayableVoucherTransaction::class);
    }

    public function merchandisers()
    {
        return $this->hasMany(Merchandiser::class);
    }

    public function systemBankTransactions()
    {
        return $this->hasMany(SystemBankTransaction::class);
    }

    public function subscriptionPayments()
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    public function rejectedBookings()
    {
        return $this->hasMany(Booking::class, 'rejected_by');
    }

    public function approvedBookings()
    {
        return $this->hasMany(Booking::class, 'approved_by');
    }   
    
    public function postedPosts()
    {
        return $this->hasMany(Post::class, 'posted_by');
    }
    
    public function readPosts()
    {
        return $this->belongsToMany(Post::class, 'post_user', 'user_id', 'post_id')
                    ->withPivot('read_at')
                    ->withTimestamps();
    }
}
