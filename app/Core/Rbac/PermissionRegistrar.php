<?php

namespace App\Core\Rbac;

use App\Core\Modularity\ModuleManager;
use Spatie\Permission\Models\Permission;

class PermissionRegistrar
{
    public function sync(): void
    {
        app(ModuleManager::class)->all()->each(function ($module): void {
            $file = $module->path.'/Permissions/permissions.php';

            if (! is_file($file)) {
                return;
            }

            foreach (require $file as $permission) {
                Permission::findOrCreate($permission, 'web');
            }
        });
    }
}
