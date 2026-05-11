<?php

use App\Core\Modularity\ModuleManager;
use App\Core\Modularity\ModuleManifest;
use Illuminate\Support\Facades\File;

it('discovers and topo-sorts modules by their declared dependencies', function () {
    $tmp = sys_get_temp_dir().'/vibesaas-modules-'.uniqid();
    File::ensureDirectoryExists("{$tmp}/Alpha");
    File::ensureDirectoryExists("{$tmp}/Beta");
    File::ensureDirectoryExists("{$tmp}/Gamma");
    File::put("{$tmp}/Alpha/module.json", json_encode(['id' => 'alpha', 'name' => 'Alpha', 'dependencies' => ['beta']]));
    File::put("{$tmp}/Beta/module.json", json_encode(['id' => 'beta', 'name' => 'Beta', 'dependencies' => ['gamma']]));
    File::put("{$tmp}/Gamma/module.json", json_encode(['id' => 'gamma', 'name' => 'Gamma']));

    config(['vibesaas.modules_path' => $tmp]);
    $manager = new ModuleManager;

    expect($manager->all()->keys()->all())->toBe(['gamma', 'beta', 'alpha'])
        ->and($manager->find('beta'))->toBeInstanceOf(ModuleManifest::class);

    File::deleteDirectory($tmp);
});

it('throws on a dependency cycle', function () {
    $tmp = sys_get_temp_dir().'/vibesaas-modules-cycle-'.uniqid();
    File::ensureDirectoryExists("{$tmp}/A");
    File::ensureDirectoryExists("{$tmp}/B");
    File::put("{$tmp}/A/module.json", json_encode(['id' => 'a', 'name' => 'A', 'dependencies' => ['b']]));
    File::put("{$tmp}/B/module.json", json_encode(['id' => 'b', 'name' => 'B', 'dependencies' => ['a']]));

    config(['vibesaas.modules_path' => $tmp]);

    try {
        (new ModuleManager)->all();
        expect(true)->toBeFalse('expected cycle to throw');
    } catch (RuntimeException $e) {
        expect($e->getMessage())->toContain('cycle');
    } finally {
        File::deleteDirectory($tmp);
    }
});
