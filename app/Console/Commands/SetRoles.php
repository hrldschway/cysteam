<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;

class SetRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'role:set
                            {user : The ID of the user}
                            {roles : The names of the roles to set, comma separated. ea: \'Admin, Sales Manager\'}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set the roles of a user. Replaces current roles';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $user = User::findOrFail($this->argument('user'));
        $roles = explode(',', $this->argument('roles'));

        $rolesToSync = Role::whereIn('name', $roles)->get()->pluck('id');

        $user->roles()->sync($rolesToSync);
    }
}
