<?php

namespace App\Core\Compliance;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

/**
 * Cascading anonymizer for right-to-be-forgotten requests.
 *
 * Personally identifying fields on the User row are replaced with deterministic hashes
 * so referential integrity + audit chain stay intact while the content becomes
 * unreadable. Agent conversations + messages owned by the user are deleted outright
 * because their textual content can leak PII the deterministic hash trick can't mask.
 */
class GdprEraser
{
    public function erase(User $user): void
    {
        $hash = hash('sha256', (string) $user->email);

        DB::transaction(function () use ($user, $hash): void {
            $user->forceFill([
                'name' => 'Deleted User',
                'email' => "deleted+{$hash}@example.invalid",
                'password' => Hash::make(str()->random(64)),
            ])->save();

            if (Schema::hasTable('consent_logs')) {
                DB::table('consent_logs')
                    ->where('user_id', $user->getKey())
                    ->delete();
            }

            if (Schema::hasTable('activity_logs')) {
                DB::table('activity_logs')
                    ->where('user_id', $user->getKey())
                    ->update(['user_id' => null]);
            }

            if (Schema::hasTable('agent_conversation_messages')) {
                $conversationIds = DB::table('agent_conversations')
                    ->where('user_id', $user->getKey())
                    ->pluck('id');

                if ($conversationIds->isNotEmpty()) {
                    DB::table('agent_conversation_messages')
                        ->whereIn('conversation_id', $conversationIds)
                        ->delete();
                    DB::table('agent_conversations')
                        ->whereIn('id', $conversationIds)
                        ->delete();
                }

                DB::table('agent_conversation_messages')
                    ->where('user_id', $user->getKey())
                    ->delete();
            }
        });
    }
}
