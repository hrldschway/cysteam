<?php

namespace App\Models;

use App\Enums\UserRole;
use BenSampo\Enum\Traits\CastsEnums;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Haruncpi\LaravelUserActivity\Traits\Loggable;

class Role extends Model
{
    use CastsEnums, HasFactory, Loggable;

    protected $table = 'user_roles';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
    ];

    protected $enumCasts = [
        'name' => UserRole::class,
    ];

    /**
     * The users that belong to the role.
     */
    // public function users()
    // {
    //     return $this->belongsToMany(User::class)->withTimestamps();
    // }
}
