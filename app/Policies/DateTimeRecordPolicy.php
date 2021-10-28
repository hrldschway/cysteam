<?php

namespace App\Policies;

use App\Models\DateTimeRecord;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class DateTimeRecordPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user)
    {
        if ($user->can('date_time_records_access')) {
            return true;
        }
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $user, DateTimeRecord $dateTimeRecord)
    {
        if ($user->can('date_time_records_show')) {
            return true;
        }
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $user)
    {
        if ($user->can('date_time_records_create')) {
            return true;
        }
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $user, DateTimeRecord $dateTimeRecord)
    {
        if ($user->can('date_time_records_edit')) {
            return true;
        }
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $user, DateTimeRecord $dateTimeRecord)
    {
        if ($user->can('date_time_records_delete')) {
            return true;
        }
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, DateTimeRecord $dateTimeRecord)
    {
        return $user->hasAnyRole(['Super Admin', 'Manager', 'Admin']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\DateTimeRecord  $dateTimeRecord
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, DateTimeRecord $dateTimeRecord)
    {
        return $user->hasRole('Super Admin');
    }
}
