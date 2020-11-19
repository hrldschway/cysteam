<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Passport\HasApiTokens;
use App\Enums\UserRole;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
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

    /**
     * The roles that belong to the user.
     */
    public function roles()
    {
        return $this->belongsToMany(Role::class);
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
     * Check if user is admin.
     * 
     * @return bool
     */
    public function isAdmin()
    {
        return $this->isRole(UserRole::ADMIN());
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
     * Check if user is accountant.
     * 
     * @return bool
     */
    public function isAccountant()
    {
        return $this->isRole(UserRole::ACCOUNTANT());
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

    /**
     * Check if user is trucking.
     * 
     * @return bool
     */
    public function isTrucking()
    {
        return $this->isRole(UserRole::TRUCKING());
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
     * Get the cart for the user.
     *
     * @return void
     */
    public function carts()
    {
        return $this->hasMany(Cart::class);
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
        return $query->where(function($query) use($searchQuery) {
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
}
