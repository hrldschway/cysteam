<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Role;

class PruneRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'role:prune';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prune roles from the database that are no longer defined in code';

    /**
     * Execute the console command.
     *
     * @return mixed
     * @throws \Exception
     */
    public function handle()
    {
        $roles = Role::withCount('users')->get();

        $userRoles = UserRole::getValues();

        foreach ($roles as $role) {
            if (! in_array($role->getOriginal('name'), $userRoles)) {
                if ($role->users_count) {
                    $this->warn("The role ". $role->getOriginal('name') . " has users assigned so can not be pruned.");
                    continue;
                }
                $role->delete();
            }
        }

        $this->table(['Role', 'Created at'], Role::all(['name', 'created_at'])->toArray());
    }
}
