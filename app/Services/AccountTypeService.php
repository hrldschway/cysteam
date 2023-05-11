<?php declare(strict_types = 1);

namespace App\Services;

use App\Enums\AccountType;
use App\Enums\UserRole;
use App\Models\ChartOfAccount;
use Spatie\Permission\Models\Role;

class AccountTypeService
{
    public function fillChartOfAccountParents()
    {
        $asset = ChartOfAccount::updateOrCreate([
            'account_type' => AccountType::ASSETS,
            'name' => AccountType::ASSETS,
            'is_locked' => true,
            'code' => '01'
        ]);

        $liability = ChartOfAccount::updateOrCreate([
            'account_type' => AccountType::LIABILITIES,
            'name' => AccountType::LIABILITIES,
            'is_locked' => true,
            'code' => '02'
        ]);

        $equity = ChartOfAccount::updateOrCreate([
            'account_type' => AccountType::EQUITY,
            'name' => AccountType::EQUITY,
            'is_locked' => true,
            'code' => '03'
        ]);

        // ASSETS CHILDREN
        ChartOfAccount::updateOrCreate([
            'parent_id' => $asset->id,
            'account_type' => AccountType::ASSETS,
            'name' => 'Current',
            'is_locked' => true,
            'code' => '01-01'
        ]);

        ChartOfAccount::updateOrCreate([
            'parent_id' => $asset->id,
            'account_type' => AccountType::ASSETS,
            'name' => 'Non-current',
            'is_locked' => true,
            'code' => '01-02'
        ]);

        // LIABILITIES CHILDREN
        ChartOfAccount::updateOrCreate([
            'parent_id' => $liability->id,
            'account_type' => AccountType::LIABILITIES,
            'name' => 'Current',
            'is_locked' => true,
            'code' => '02-01'
        ]);

        ChartOfAccount::updateOrCreate([
            'parent_id' => $liability->id,
            'account_type' => AccountType::LIABILITIES,
            'name' => 'Non-current',
            'is_locked' => true,
            'code' => '02-02'
        ]);

        // EQUITY CHILDREN
        ChartOfAccount::updateOrCreate([
            'parent_id' => $equity->id,
            'account_type' => AccountType::EQUITY,
            'name' => 'Owners Equity',
            'is_locked' => true,
            'code' => '03-01'
        ]);

        ChartOfAccount::updateOrCreate([
            'parent_id' => $equity->id,
            'account_type' => AccountType::EQUITY,
            'name' => 'Income',
            'is_locked' => true,
            'code' => '03-02'
        ]);

        ChartOfAccount::updateOrCreate([
            'parent_id' => $equity->id,
            'account_type' => AccountType::EQUITY,
            'name' => 'Expenses',
            'is_locked' => true,
            'code' => '03-03'
        ]);
    }
}
