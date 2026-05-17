<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use App\Models\AIConversation;
use App\Services\AI\BookAssistantService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class BookAssistantController extends Controller
{
    public function __construct(protected BookAssistantService $assistant)
    {
    }

    public function index(): View
    {
        return view('ai.book-assistant');
    }

    public function history(Request $request): JsonResponse
    {
        $conversationId = $request->integer('conversation_id') ?: null;

        return response()->json([
            'messages' => $this->assistant->history($request->user(), $request->session()->getId(), $conversationId),
        ]);
    }

    public function message(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'min:2', 'max:'.(int) config('ai.book_assistant.max_message_length', 1200)],
            'conversation_id' => ['nullable', 'integer'],
        ]);

        $result = $this->assistant->respond(
            $validated['message'],
            $request->user(),
            $request->session()->getId(),
            $validated['conversation_id'] ?? null,
        );

        return response()->json($result);
    }

    public function reset(Request $request): JsonResponse
    {
        if (Schema::hasTable('ai_conversations')) {
            $query = AIConversation::query()
                ->where('feature', 'book_assistant')
                ->where('status', 'active');

            $request->user()
                ? $query->where('user_id', $request->user()->id)
                : $query->where('session_id', $request->session()->getId());

            $query->update(['status' => 'closed']);
        }

        return response()->json([
            'message' => 'Conversation reset.',
        ]);
    }
}
