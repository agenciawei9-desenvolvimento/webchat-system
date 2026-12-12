@extends('layouts.admin')
@section('header','Conversas')
@section('subtitle','Acompanhe os atendimentos, veja quem aguarda atendente e responda no modo humano.')
@section('actions')
  <a class="btn sm {{ request('filter')==='waiting' ? '' : 'gray' }}" href="{{ route('admin.conversations.index',['filter'=>'waiting']) }}">Aguardando atendente ({{ $waiting }})</a>
  <a class="btn sm {{ request('filter')!=='waiting' ? '' : 'gray' }}" href="{{ route('admin.conversations.index') }}">Todas</a>
@endsection
@section('content')
<div class="card">
  <p class="muted" style="margin-top:0;line-height:1.6"><strong>Como funciona:</strong> quando o cliente escolhe uma opção que leva a uma etapa de “atendimento humano”, a conversa fica <span class="badge orange">Aguardando atendente</span> e o cliente pode digitar mensagens. Responda pela tela da conversa. Ao responder, o aviso de espera é removido.</p>
  <table>
    <thead><tr><th>Cliente</th><th>Telefone</th><th>Workspace</th><th>Modo</th><th>Status</th><th>Última msg</th><th></th></tr></thead>
    <tbody>
      @forelse($conversations as $c)
      <tr>
        <td><strong>{{ $c->client_name ?: '-' }}</strong></td>
        <td>{{ $c->client_phone ?: '-' }}</td>
        <td>{{ $c->workspace->name ?? '-' }}</td>
        <td>@if($c->chat_mode==='human') <span class="badge blue">Humano</span> @else <span class="badge gray">Bot</span> @endif</td>
        <td>
          @if($c->awaiting_agent) <span class="badge orange">Aguardando atendente</span>
          @elseif($c->status==='open') <span class="badge green">Aberta</span>
          @else <span class="badge gray">Fechada</span> @endif
        </td>
        <td>{{ optional($c->last_message_at)->format('d/m/Y H:i') }}</td>
        <td><a class="btn sm gray" href="{{ route('admin.conversations.show',$c) }}">Abrir</a></td>
      </tr>
      @empty
      <tr><td colspan="7" class="muted">Nenhuma conversa encontrada.</td></tr>
      @endforelse
    </tbody>
  </table>
  <div style="margin-top:12px">{{ $conversations->links() }}</div>
</div>
@endsection
