<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\FlowOption;
use App\Models\FlowStep;
use App\Models\Message;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ChatController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $workspace = Workspace::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $auth = $this->decodeAuth((string) $request->query('auth', ''));
        $autoInicio = $request->query('auto_inicio') == '1';

        $conversation = null;
        if ($auth && !empty($auth['telefone']) && !empty($auth['token'])) {
            $conversation = Conversation::firstOrCreate(
                [
                    'workspace_id' => $workspace->id,
                    'client_phone' => preg_replace('/\D+/', '', $auth['telefone']),
                    'client_token' => $auth['token'],
                ],
                [
                    'client_name' => $auth['nome'] ?? 'Visitante',
                    'token_issued_at' => !empty($auth['emitidoEm']) ? Carbon::createFromTimestamp((int)$auth['emitidoEm']) : null,
                    'status' => 'open',
                    'chat_mode' => 'bot',
                    'awaiting_agent' => false,
                    'last_message_at' => now(),
                ]
            );
            if (!empty($auth['nome']) && $conversation->client_name !== $auth['nome']) {
                $conversation->update(['client_name' => $auth['nome']]);
            }
            if ($autoInicio && $conversation->messages()->count() === 0) {
                $this->startFlow($workspace, $conversation, $auth);
            }
        }

        return view('chat.show', [
            'workspace' => $workspace,
            'auth' => $auth,
            'conversation' => $conversation,
            'initialMessages' => $conversation ? $conversation->messages()->orderBy('id')->get() : collect(),
            'currentOptions' => $this->currentOptions($conversation),
            'chatMode' => $conversation->chat_mode ?? 'bot',
        ]);
    }

    public function start(Request $request, string $slug)
    {
        $workspace = Workspace::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
        ]);
        $token = bin2hex(random_bytes(16));
        $conversation = Conversation::create([
            'workspace_id' => $workspace->id,
            'client_name' => $data['name'],
            'client_phone' => preg_replace('/\D+/', '', $data['phone']),
            'client_token' => $token,
            'token_issued_at' => now(),
            'status' => 'open',
            'chat_mode' => 'bot',
            'awaiting_agent' => false,
            'last_message_at' => now(),
        ]);
        $this->startFlow($workspace, $conversation, ['nome'=>$data['name'],'telefone'=>$data['phone']]);
        $conversation->refresh();
        return response()->json([
            'ok' => true,
            'conversation_id' => $conversation->id,
            'token' => $token,
            'options' => $this->currentOptions($conversation),
            'chat_mode' => $conversation->chat_mode,
        ]);
    }

    public function messages(Request $request, string $slug)
    {
        $workspace = Workspace::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $conversation = $this->findConversation($workspace, (string)$request->query('phone',''), (string)$request->query('token',''));
        if (!$conversation) return response()->json(['messages' => [], 'options' => [], 'chat_mode' => 'bot']);
        $after = (int) $request->query('after', 0);
        $msgs = $conversation->messages()->where('id', '>', $after)->orderBy('id')->get()
            ->map(fn($m) => [
                'id' => $m->id,
                'sender_type' => $m->sender_type,
                'sender_name' => $m->sender_name,
                'body' => $m->body,
                'created_at' => $m->created_at->format('H:i'),
            ]);
        return response()->json([
            'messages' => $msgs,
            'options' => $this->currentOptions($conversation),
            'chat_mode' => $conversation->chat_mode,
        ]);
    }

    public function message(Request $request, string $slug)
    {
        $workspace = Workspace::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $data = $request->validate([
            'token' => 'required|string',
            'phone' => 'required|string',
            'name' => 'nullable|string|max:120',
            'option_id' => 'nullable|integer',
            'body' => 'nullable|string|max:2000',
        ]);
        $conversation = $this->findConversation($workspace, $data['phone'], $data['token']);
        if (!$conversation) return response()->json(['ok'=>false,'error'=>'Conversa não encontrada'], 404);

        // Human mode: accept free text
        if ($conversation->chat_mode === 'human') {
            $body = trim((string)($data['body'] ?? ''));
            if ($body === '') return response()->json(['ok'=>false,'error'=>'Digite uma mensagem.'], 422);
            $conversation->messages()->create([
                'sender_type' => 'client',
                'sender_name' => $data['name'] ?: $conversation->client_name,
                'body' => $body,
            ]);
            $conversation->update([
                'last_message_at' => now(),
                'awaiting_agent' => true,
                'status' => 'open',
                'client_name' => $data['name'] ?: $conversation->client_name,
            ]);
            return response()->json(['ok'=>true,'options'=>[], 'chat_mode'=>'human']);
        }

        // Bot mode: option click
        $optionId = $data['option_id'] ?? null;
        if (!$optionId) return response()->json(['ok'=>false,'error'=>'Selecione uma opção.'], 422);
        $option = FlowOption::with('nextStep.options')->find($optionId);
        if (!$option) return response()->json(['ok'=>false,'error'=>'Opção inválida'], 422);
        $currentStepId = $conversation->current_step_id;
        if (!$currentStepId || $option->flow_step_id != $currentStepId) {
            return response()->json(['ok'=>false,'error'=>'Opção não disponível nesta etapa'], 422);
        }
        $step = FlowStep::where('id', $currentStepId)->where('workspace_id', $workspace->id)->first();
        if (!$step) return response()->json(['ok'=>false,'error'=>'Etapa inválida'], 422);

        $conversation->messages()->create([
            'sender_type' => 'client',
            'sender_name' => $data['name'] ?: $conversation->client_name,
            'body' => $option->label,
        ]);

        $result = $option->result_message;
        if ($result) {
            $conversation->messages()->create([
                'sender_type' => 'agent',
                'sender_name' => $workspace->name,
                'body' => $this->renderText($result, $conversation, $workspace),
            ]);
        }

        $next = $option->nextStep;
        if ($next && $next->workspace_id == $workspace->id) {
            $conversation->current_step_id = $next->id;
            $conversation->messages()->create([
                'sender_type' => 'agent',
                'sender_name' => $workspace->name,
                'body' => $this->renderText($next->message, $conversation, $workspace),
            ]);
            // handover step: switch to human mode
            if ($next->is_handover) {
                $conversation->chat_mode = 'human';
                $conversation->awaiting_agent = true;
                $conversation->current_step_id = null; // no more bot options
            }
        } else {
            $conversation->current_step_id = null;
            // if no next step and no options left, keep bot mode but ended (options empty)
        }

        $conversation->last_message_at = now();
        if (!empty($data['name'])) $conversation->client_name = $data['name'];
        $conversation->save();

        $conversation->refresh();
        return response()->json([
            'ok' => true,
            'options' => $this->currentOptions($conversation),
            'chat_mode' => $conversation->chat_mode,
        ]);
    }

    private function startFlow(Workspace $workspace, Conversation $conversation, array $auth): void
    {
        $start = FlowStep::where('workspace_id', $workspace->id)->where('is_start', true)->orderBy('sort_order')->orderBy('id')->first();
        if (!$start) {
            $start = FlowStep::where('workspace_id', $workspace->id)->orderBy('sort_order')->orderBy('id')->first();
        }
        if ($start) {
            $conversation->messages()->create([
                'sender_type' => 'agent',
                'sender_name' => $workspace->name,
                'body' => $this->renderText($start->message, $conversation, $workspace, $auth),
            ]);
            $updates = ['current_step_id' => $start->id, 'last_message_at' => now(), 'chat_mode' => 'bot'];
            if ($start->is_handover) {
                $updates['chat_mode'] = 'human';
                $updates['awaiting_agent'] = true;
                $updates['current_step_id'] = null;
            }
            $conversation->update($updates);
        } else {
            $text = $workspace->auto_start_message ?: "Olá! Como podemos ajudar?";
            $conversation->messages()->create([
                'sender_type' => 'agent',
                'sender_name' => $workspace->name,
                'body' => $this->renderText($text, $conversation, $workspace, $auth),
            ]);
            $conversation->update(['last_message_at' => now()]);
        }
    }

    private function currentOptions(?Conversation $conversation): array
    {
        if (!$conversation || $conversation->chat_mode === 'human' || !$conversation->current_step_id) return [];
        $step = FlowStep::with('options')->find($conversation->current_step_id);
        if (!$step) return [];
        return $step->options->map(fn($o) => ['id'=>$o->id,'label'=>$o->label])->values()->all();
    }

    private function findConversation(Workspace $workspace, string $phone, string $token): ?Conversation
    {
        $phone = preg_replace('/\D+/', '', $phone);
        return Conversation::where('workspace_id', $workspace->id)
            ->where('client_phone', $phone)
            ->where('client_token', $token)
            ->first();
    }

    private function renderText(string $text, Conversation $c, Workspace $w, array $auth = []): string
    {
        $name = $c->client_name ?: ($auth['nome'] ?? 'cliente');
        $phone = $c->client_phone ?: ($auth['telefone'] ?? '');
        return str_replace(['{nome}','{telefone}','{empresa}'], [$name,$phone,$w->name], $text);
    }

    private function decodeAuth(string $auth): ?array
    {
        if ($auth === '') return null;
        $auth = strtr($auth, '-_', '+/');
        $pad = strlen($auth) % 4;
        if ($pad) $auth .= str_repeat('=', 4 - $pad);
        $json = base64_decode($auth, true);
        if ($json === false) return null;
        $data = json_decode($json, true);
        return is_array($data) ? $data : null;
    }
}
