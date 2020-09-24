<?php

namespace App\Console\Commands;

use App\Services\RoleService;
use Illuminate\Console\Command;
use Illuminate\Console\OutputStyle;
use App\Enums\UserRole;
use App\Models\Role;

class FillRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'role:fill';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fill the roles table with available roles';

    /**
     * Execute the console command.
     *
     * @param RoleService $roleService
     * @return mixed
     */
    public function handle(RoleService $roleService)
    {
        $roleService->fillRoles();

        $this->table(['Role', 'Created at'], Role::all(['name', 'created_at'])->toArray());
    }
}
