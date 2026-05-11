<?php

/**
 * Spec freshness gate.
 *
 * Fails CI if:
 *  - a module exists under app/Modules/* without a docs/spec.md;
 *  - .ai/specs/ contains no dated SPEC files; or
 *  - the most recent SPEC is older than the configurable horizon (default 180 days).
 */
$root = dirname(__DIR__);
$horizonDays = (int) (getenv('SPEC_HORIZON_DAYS') ?: 180);

$errors = [];

foreach (glob("{$root}/app/Modules/*", GLOB_ONLYDIR) ?: [] as $moduleDir) {
    if (! is_file("{$moduleDir}/docs/spec.md")) {
        $errors[] = 'Missing docs/spec.md for module: '.basename($moduleDir);
    }
}

$specFiles = glob("{$root}/.ai/specs/*.md") ?: [];
if ($specFiles === []) {
    $errors[] = 'No SPECs found in .ai/specs/';
} else {
    $youngestMtime = max(array_map('filemtime', $specFiles));
    $ageDays = (time() - $youngestMtime) / 86400;
    if ($ageDays > $horizonDays) {
        $errors[] = sprintf('Most recent SPEC is %.0f days old (horizon: %d).', $ageDays, $horizonDays);
    }
}

if ($errors) {
    foreach ($errors as $e) {
        fwrite(STDERR, "- {$e}\n");
    }
    exit(1);
}

echo "Spec freshness OK\n";
