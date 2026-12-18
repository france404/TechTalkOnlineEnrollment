<?php

namespace App\Services\Support;

use App\Models\User;
use Illuminate\Http\Request;

class SupportChat
{
    public const SESSION_KEY = 'support_chat_history';

    public const HISTORY_LIMIT = 8;

    public function __construct(
        private WorkflowKnowledge $knowledge,
        private GeminiSupportClient $gemini,
    ) {}

    public function reply(Request $request, string $message): string
    {
        $user = $request->user() instanceof User ? $request->user() : null;

        if ($this->knowledge->isOutOfScope($message, $user)) {
            return $this->knowledge->refusalReply($message, $user);
        }

        if (! $this->gemini->isConfigured()) {
            return $this->knowledge->fallbackReply($message, $user);
        }

        $history = $this->history($request, $user);
        $reply = $this->gemini->generate(
            $this->knowledge->systemPrompt($user),
            $history,
            $message,
        );

        if ($reply === null) {
            return $this->knowledge->unavailableReply($message);
        }

        $this->remember($request, $history, $message, $reply, $user);

        return $reply;
    }

    public function historyKey(?User $user): string
    {
        return self::SESSION_KEY.':'.$this->knowledge->audience($user);
    }

    /**
     * @return list<array{role: string, content: string}>
     */
    private function history(Request $request, ?User $user): array
    {
        $history = $request->session()->get($this->historyKey($user), []);

        if (! is_array($history)) {
            return [];
        }

        $normalized = [];

        foreach ($history as $turn) {
            if (! is_array($turn) || ! isset($turn['role'], $turn['content'])) {
                continue;
            }

            if (! in_array($turn['role'], ['user', 'assistant'], true) || ! is_string($turn['content'])) {
                continue;
            }

            $normalized[] = [
                'role' => $turn['role'],
                'content' => $turn['content'],
            ];
        }

        return $normalized;
    }

    /**
     * @param  list<array{role: string, content: string}>  $history
     */
    private function remember(Request $request, array $history, string $message, string $reply, ?User $user): void
    {
        $history[] = ['role' => 'user', 'content' => $message];
        $history[] = ['role' => 'assistant', 'content' => $reply];

        $request->session()->put(
            $this->historyKey($user),
            array_slice($history, -self::HISTORY_LIMIT),
        );
    }
}
