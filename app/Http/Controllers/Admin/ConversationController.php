<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use Illuminate\Http\Request;

class ConversationController extends Controller
{
    public function index(Request $request)
    {
        $q = Conversation::with('workspace')->latest('last_message_at');
        if ($request->query('filter') === 'waiting') $q->where('awaiting_agent', true)->where('status','open');
        $conversations = $q->paginate(20)->withQueryString();
        $waiting = Conversation::where('awaiting_agent', true)->where('status','open')->count();
        return view('admin.conversations.index', compact('conversations','waiting'));
    }

    public function show(Conversation $conversation)
    {
        $conversation->load(['workspace', 'messages']);
        return view('admin.conversations.show', compact('conversation'));
    }

    public function reply(Request $request, Conversation $conversation)
    {
        $data = $request->validate(['body' => 'required|string|max:2000']);
        $user = $request->attributes->get('adminUser');
        $conversation->messages()->create([
            'sender_type' => 'agent',
            'sender_name' => $user ? $user->name : session('admin_user_name', 'Atendente'),
            'body' => $data['body'],
        ]);
        $conversation->update(['last_message_at' => now(), 'awaiting_agent' => false, 'chat_mode' => 'human']);
        return back()->with('ok', 'Mensagem enviada ao cliente.');
    }

    public function close(Conversation $conversation)
    {
        $conversation->update(['status' => 'closed', 'awaiting_agent' => false]);
        return back()->with('ok', 'Conversa encerrada.');
    }

    public function reopen(Conversation $conversation)
    {
        $conversation->update(['status' => 'open']);
        return back()->with('ok', 'Conversa reaberta.');
    }
}
