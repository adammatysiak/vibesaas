<?php

namespace App\Console\Commands;

use App\Core\Rbac\PermissionRegistrar;
use Illuminate\Console\Command;

class SyncPermissionsCommand extends Command
{
    protected $signature = 'rbac:sync';

    protected $description = 'Sync permissions declared by all vibesaas modules.';

    public function handle(PermissionRegistrar $permissions): int
    {
        $permissions->sync();
        $this->info('Module permissions synced.');

        return self::SUCCESS;
    }
}
