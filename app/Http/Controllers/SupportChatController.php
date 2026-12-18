<?php

namespace App\Http\Controllers;

use App\Http\Requests\SupportChatRequest;
use App\Services\Support\SupportChat;
use Illuminate\Http\JsonResponse;

class SupportChatController extends Controller
{
    /**
     * Answer a workflow-only support question.
     */
    public function __invoke(SupportChatRequest $request, SupportChat $supportChat): JsonResponse
    {
        return response()->json([
            'reply' => $supportChat->reply($request, $request->validated('message')),
        ]);
    }
}
