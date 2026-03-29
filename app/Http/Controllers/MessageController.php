<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    /**
     * Display all conversations for the authenticated user
     */
    public function index()
    {
        $user = Auth::user();

        // Get all conversations for this user
        $conversations = Conversation::where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->with(['userOne', 'userTwo', 'latestMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Add other user info and unread count to each conversation
        /** @var \App\Models\Conversation $conversation */
        foreach ($conversations as $conversation) {
            $conversation->otherUser = $conversation->getOtherUser($user->id);
            $conversation->unreadCount = $conversation->unreadCount($user->id);
        }

        return view('messages.index', compact('conversations'));
    }

    /**
     * Show a specific conversation
     */
    public function show($userId)
    {
        $currentUser = Auth::user();
        $otherUser = User::findOrFail($userId);

        // Find or create conversation
        $conversation = Conversation::findOrCreate($currentUser->id, $otherUser->id);

        // Get all messages in this conversation
        $messages = $conversation->messages()
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark all received messages as read
        Message::where('conversation_id', $conversation->id)
            ->where('receiver_id', $currentUser->id)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return view('messages.show', compact('conversation', 'messages', 'otherUser'));
    }

    /**
     * Send a new message (text or voice)
     */
    public function store(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required_without:voice|nullable|string|max:5000',
            'voice' => 'required_without:message|nullable|file|mimes:webm,ogg,mp3,wav,mp4|max:10240',
            'voice_duration' => 'nullable|integer|min:1',
        ]);

        $currentUser = Auth::user();
        $receiverId = $request->receiver_id;

        // Find or create conversation
        $conversation = Conversation::findOrCreate($currentUser->id, $receiverId);

        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id' => $currentUser->id,
            'receiver_id' => $receiverId,
        ];

        // Handle voice message
        if ($request->hasFile('voice')) {
            $path = $request->file('voice')->store('voice_messages', 'public');
            $messageData['type'] = 'voice';
            $messageData['voice_path'] = $path;
            $messageData['voice_duration'] = $request->voice_duration ?? 0;
            $messageData['message'] = null;
        } else {
            $messageData['type'] = 'text';
            $messageData['message'] = $request->message;
        }

        // Create the message
        $message = Message::create($messageData);

        // Update conversation's last message timestamp
        $conversation->update([
            'last_message_at' => now(),
        ]);

        // Return JSON for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender'),
                'voice_url' => $message->voice_path ? asset('storage/' . $message->voice_path) : null,
            ]);
        }

        return redirect()->route('messages.show', $receiverId)
            ->with('success', 'Message sent successfully!');
    }

    /**
     * Get new messages for a conversation (for AJAX polling)
     */
    public function getNewMessages($conversationId, Request $request)
    {
        $lastMessageId = $request->query('last_message_id', 0);

        $messages = Message::where('conversation_id', $conversationId)
            ->where('id', '>', $lastMessageId)
            ->with(['sender'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read if they're for the current user
        $currentUser = Auth::user();
        Message::where('conversation_id', $conversationId)
            ->where('receiver_id', $currentUser->id)
            ->where('id', '>', $lastMessageId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Start a new conversation (from Connect button)
     */
    public function startConversation($userId)
    {
        return redirect()->route('messages.show', $userId);
    }
}
