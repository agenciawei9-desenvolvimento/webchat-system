@extends('layouts.admin')
@section('header','Conversa #' . $conversation->id)
@section('subtitle','Histórico completo e resposta ao cliente.')
@section('actions')<a class="btn gray" href="{{ route('admin.conversations.index') }}">Voltar</a>@endsection
@section('content')
<div class="two">
  <div class="card">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap;margin-bottom:12px">
      <div>
        <h3 style="margin:0">Mensagens</h3>
        <p class="muted" style="margin:4px 0 0">O cliente vê suas respostas em tempo real na tela do chat.</p>
      </div>
      <div class="actions">
        @if($conversation->status==='open')
          <form method="POST" action="{{ route('admin.conversations.close',$conversation) }}">@csrf <button class="btn sm gray" type="submit">Encerrar</button></form>
        @else
          <form method="POST" action="{{ route('admin.conversations.reopen',$conversation) }}">@csrf <button class="btn sm gray" type="submit">Reabrir</button></form>
        @endif
      </div>
    </div>

    <div style="max-height:460px;overflow:auto;border:1px solid #e5e7eb;border-radius:12px;padding:14px;background:#f8fafc">
      @forelse($conversation->messages as $m)
        <div style="margin-bottom:10px;display:flex;justify-content:{{ $m->sender_type=='client' ? 'flex-end':'flex-start' }}">
          <div style="max-width:78%;padding:10px 12px;border-radius:12px;background:{{ $m->sender_type=='client' ? '#dbeafe':'#ffffff' }};border:1px solid #e5e7eb;box-shadow:0 1px 1px rgba(0,0,0,.03)">
            <div style="font-size:11px;color:#6b7280;margin-bottom:4px">{{ $m->sender_name ?: $m->sender_type }} · {{ $m->created_at->format('d/m H:i') }}</div>
            <div style="white-space:pre-wrap;font-size:14px;line-height:1.45">{{ $m->body }}</div>
          </div>
        </div>
      @empty
        <div class="muted">Nenhuma mensagem.</div>
      @endforelse
    </div>

    <form method="POST" action="{{ route('admin.conversations.reply',$conversation) }}" style="margin-top:14px">
      @csrf
      <label>Responder ao cliente (atendimento humano)</label>
      <textarea name="body" rows="4" required placeholder="Digite a resposta para o cliente..."></textarea>
      <div style="margin-top:10px;display:flex;gap:10px;align-items:center">
        <button class="btn" type="submit">Enviar resposta</button>
        <span class="muted">Ao enviar, a conversa sai de "aguardando atendente".</span>
      </div>
    </form>
  </div>

  <div>
    <div class="card">
      <h3 style="margin-top:0">Detalhes</h3>
      <div style="font-size:14px;line-height:1.9">
        <div><strong>Cliente:</strong> {{ $conversation->client_name ?: '-' }}</div>
        <div><strong>Telefone:</strong> {{ $conversation->client_phone ?: '-' }}</div>
        <div><strong>Workspace:</strong> {{ $conversation->workspace->name ?? '-' }}</div>
        <div><strong>Modo:</strong> @if($conversation->chat_mode==='human')<span class="badge blue">Humano</span>@else<span class="badge gray">Bot</span>@endif</div>
        <div><strong>Status:</strong>
          @if($conversation->awaiting_agent) <span class="badge orange">Aguardando atendente</span>
          @elseif($conversation->status==='open') <span class="badge green">Aberta</span>
          @else <span class="badge gray">Fechada</span> @endif
        </div>
        <div><strong>Token emitido em:</strong> {{ optional($conversation->token_issued_at)->format('d/m/Y H:i:s') ?: '-' }}</div>
        <div><strong>Última atividade:</strong> {{ optional($conversation->last_message_at)->format('d/m/Y H:i:s') ?: '-' }}</div>
      </div>
    </div>
    <div class="card help">
      <h4>Quando usar</h4>
      <ul>
        <li>Se o status for <strong>Aguardando atendente</strong>, responda aqui.</li>
        <li>Quando a etapa do fluxo é de "atendimento humano", o cliente consegue digitar mensagens no chat.</li>
        <li>Use <strong>Encerrar</strong> quando o atendimento terminar.</li>
      </ul>
    </div>
  </div>
</div>
@endsection
