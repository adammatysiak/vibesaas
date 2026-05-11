<?php

use App\Core\Compliance\GdprEraser;
use App\Core\Compliance\GdprExporter;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

it('includes agent conversations in the export bundle and erases them on forget', function () {
    $user = User::query()->create([
        'name' => 'Adam',
        'email' => 'adam@example.test',
        'password' => bcrypt('secret'),
    ]);

    $conversationId = (string) Str::uuid();
    DB::table('agent_conversations')->insert([
        'id' => $conversationId,
        'user_id' => $user->id,
        'title' => 'Helping Adam',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    DB::table('agent_conversation_messages')->insert([
        'id' => (string) Str::uuid(),
        'conversation_id' => $conversationId,
        'user_id' => $user->id,
        'agent' => 'App\\Test\\Agent',
        'role' => 'user',
        'content' => 'hello',
        'attachments' => '[]',
        'tool_calls' => '[]',
        'tool_results' => '[]',
        'usage' => '{}',
        'meta' => '{}',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $bundle = app(GdprExporter::class)->export($user);

    expect($bundle['agent_conversations'])->toHaveCount(1)
        ->and($bundle['agent_conversations'][0]['title'])->toBe('Helping Adam')
        ->and($bundle['agent_conversations'][0]['messages'])->toHaveCount(1);

    app(GdprEraser::class)->erase($user);

    expect(DB::table('agent_conversations')->where('user_id', $user->id)->count())->toBe(0)
        ->and(DB::table('agent_conversation_messages')->where('user_id', $user->id)->count())->toBe(0)
        ->and($user->fresh()->email)->toStartWith('deleted+');
})->group('gdpr-export');
