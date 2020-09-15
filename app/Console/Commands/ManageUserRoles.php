<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Role;

class ManageUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'role:manage';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage roles of user';

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
        $input = $this->getInput();

        /** @var User $user */
        $user = User::where('email', $input['email'])->first();
        /** @var Role $role */
        $role = Role::where('name', $input['role'])->firstOrFail();

        if (!$user) {
            $this->error("User with email '{$input['email']}' does not exist");
            return;
        }

        switch ($input['action']) {
            case "attach":
                $this->attachRole($user, $role);
                break;
            case "detach":
                $this->detachRole($user, $role);
                break;
        }
    }

    public function attachRole(User $user, Role $role)
    {
        $syncResult = $user->roles()->sync($role, false);
        if (!$syncResult['attached']) {
            $this->error('Role ' . $role->name->value . ' is not successfully attached to ' . $user->email);
            return;
        }

        $this->info('Role ' . $role->name->value . ' successfully attached to ' . $user->email);
    }

    public function detachRole(User $user, Role $role)
    {
        if (!$user->roles()->detach($role->id)) {
            $this->error('Role ' . $role->name->value . ' is not successfully detached to ' . $user->email);
            return;
        }

        $this->info('Role ' . $role->name->value . ' successfully detached to ' . $user->email);
    }

    private function getInput(): array
    {
        return [
            'action' => $this->choice('Do you want to attach or detach the role from a user?', ['attach', 'detach']),
            'email' => $this->ask('What is the email address of the user?'),
            'role' => $this->choice(
                'Which role do you want to attach or detach',
                Role::all()->pluck('name.value')->toArray()
            ),
        ];
    }
}
