<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    // Show all conversations of the logged-in user
    public function index()
    {
        $userId = auth()->id();

        $conversations = Conversation::with([
            'userOne',
            'userTwo',
        ])
            ->where(function ($query) use ($userId) {
                $query->where('user_one_id', $userId)
                    ->orWhere('user_two_id', $userId);
            })
            ->latest('updated_at')
            ->get();

        // Load the latest message visible to the current user
        foreach ($conversations as $conversation) {
            $latestMessage = $this->visibleMessagesQuery($conversation)
                ->latest()
                ->first();

            $conversation->setRelation(
                'messages',
                $latestMessage ? collect([$latestMessage]) : collect()
            );
        }

        return view('conversations.index', compact('conversations'));
    }

    // Show a single conversation
    public function show(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        // Mark visible received messages as read
        $this->visibleMessagesQuery($conversation)
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load([
            'userOne',
            'userTwo',
        ]);

        $messages = $this->visibleMessagesQuery($conversation)
            ->with('sender')
            ->oldest()
            ->paginate(30);

        return view('conversations.show', compact(
            'conversation',
            'messages'
        ));
    }

    // Send a new message
    public function store(Request $request, Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        $validated = $request->validate([
            'message' => 'required|string|max:5000',
        ]);

        $conversation->messages()->create([
            'sender_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        $conversation->touch();

        return redirect()
            ->route('conversations.show', $conversation)
            ->with('success', 'Message sent successfully!');
    }

    // Delete a message only for the logged-in user
    public function deleteForMe(
        Conversation $conversation,
        Message $message
    ) {
        $this->authorizeConversation($conversation);
        $this->authorizeMessage($conversation, $message);

        if ($conversation->user_one_id === auth()->id()) {
            $message->update([
                'deleted_for_user_one_at' => now(),
            ]);
        } else {
            $message->update([
                'deleted_for_user_two_at' => now(),
            ]);
        }

        return redirect()
            ->route('conversations.show', $conversation)
            ->with('success', 'Message deleted for you.');
    }

    // Unsend a message for everyone
    public function unsend(
        Conversation $conversation,
        Message $message
    ) {
        $this->authorizeConversation($conversation);
        $this->authorizeMessage($conversation, $message);

        // Only the original sender can unsend their message
        abort_unless($message->sender_id === auth()->id(), 403);

        if (!$message->unsent_at) {
            $message->update([
                'message' => '',
                'unsent_at' => now(),
            ]);
        }

        return redirect()
            ->route('conversations.show', $conversation)
            ->with('success', 'Message unsent for everyone.');
    }

    // Clear chat history only for the logged-in user
    public function clearHistory(Conversation $conversation)
    {
        $this->authorizeConversation($conversation);

        if ($conversation->user_one_id === auth()->id()) {
            $conversation->update([
                'cleared_for_user_one_at' => now(),
            ]);
        } else {
            $conversation->update([
                'cleared_for_user_two_at' => now(),
            ]);
        }

        return redirect()
            ->route('conversations.show', $conversation)
            ->with('success', 'Your chat history has been cleared.');
    }

    // Get messages visible to the current user
    private function visibleMessagesQuery(Conversation $conversation)
    {
        $query = $conversation->messages();

        if ($conversation->user_one_id === auth()->id()) {
            $query->whereNull('deleted_for_user_one_at');

            if ($conversation->cleared_for_user_one_at) {
                $query->where(
                    'created_at',
                    '>',
                    $conversation->cleared_for_user_one_at
                );
            }
        } else {
            $query->whereNull('deleted_for_user_two_at');

            if ($conversation->cleared_for_user_two_at) {
                $query->where(
                    'created_at',
                    '>',
                    $conversation->cleared_for_user_two_at
                );
            }
        }

        return $query;
    }

    // Check whether the logged-in user belongs to this conversation
    private function authorizeConversation(Conversation $conversation): void
    {
        abort_unless(
            in_array(auth()->id(), [
                $conversation->user_one_id,
                $conversation->user_two_id,
            ]),
            403
        );
    }

    // Check whether the message belongs to this conversation
    private function authorizeMessage(
        Conversation $conversation,
        Message $message
    ): void {
        abort_unless(
            $message->conversation_id === $conversation->id,
            404
        );
    }
}
