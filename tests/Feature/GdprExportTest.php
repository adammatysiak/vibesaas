<?php

use App\Core\Compliance\GdprExporter;
use App\Models\User;

it('exports a user GDPR payload with identifying fields', function () {
    $user = User::query()->create([
        'name' => 'Alice',
        'email' => 'alice@example.test',
        'password' => bcrypt('secret'),
    ]);

    $payload = app(GdprExporter::class)->export($user);

    expect($payload)
        ->toHaveKey('generated_at')
        ->and($payload['user'])->toMatchArray([
            'name' => 'Alice',
            'email' => 'alice@example.test',
        ]);
})->group('gdpr-export');
