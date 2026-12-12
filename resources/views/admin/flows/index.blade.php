@extends('layouts.admin')
@section('header','Fluxo de opções - ' . $workspace->name)
@section('subtitle','Configure as perguntas, botões e encaminhamentos do atendimento automático.')
@section('actions')<a class="btn gray" href="{{ route('admin.workspaces.index') }}">Voltar</a>@endsection
@section('content')
<div class="card help">
  <h4>Como montar o fluxo (importante)</h4>
  <ul>
    <li><strong>Etapa:</strong> é uma mensagem que o sistema mostra ao cliente. Marque <em>Etapa inicial</em> para ser a primeira.</li>
    <li><strong>Opções (botões):</strong> são as escolhas do cliente. Cada opção pode ter uma <em>resposta do sistema</em> e apontar para a <em>próxima etapa</em>.</li>
    <li><strong>Atendimento humano:</strong> marque <em>Encaminhar para atendente humano</em> na etapa de atendimento. Quando o cliente chegar nela, o chat libera campo de texto e a conversa aparece como "Aguardando atendente" no painel.</li>
    <li><strong>Variáveis:</strong> use <code>{nome}</code>, <code>{telefone}</code>, <code>{empresa}</code> nas mensagens.</li>
    <li><strong>Encerrar:</strong> deixe "Próxima etapa" vazia para finalizar o fluxo naquela opção.</li>
  </ul>
</div>

<div class="card">
  <h3 style="margin-top:0">Nova etapa</h3>
  <form method="POST" action="{{ route('admin.workspaces.flow.steps.store',$workspace) }}">
    @csrf
    <div class="row">
      <div><label>Título (interno, só para organização)</label><input name="title" placeholder="Ex: Menu inicial"></div>
      <div><label>Ordem de exibição</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <label>Mensagem da etapa (o que o cliente verá)</label>
    <textarea name="message" rows="3" required placeholder="Olá {nome}! Escolha uma opção:"></textarea>
    <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:8px">
      <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_start" value="1" style="width:auto"> Etapa inicial (primeira mensagem)</label>
      <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_handover" value="1" style="width:auto"> Encaminhar para atendente humano (libera digitação do cliente)</label>
    </div>
    <div style="margin-top:12px"><button class="btn" type="submit">Adicionar etapa</button></div>
  </form>
</div>

@foreach($workspace->flowSteps as $step)
<div class="card">
  <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap">
    <div>
      <strong>#{{ $step->id }} {{ $step->title ?: 'Etapa' }}</strong>
      @if($step->is_start) <span class="badge green">Inicial</span> @endif
      @if($step->is_handover) <span class="badge orange">Atendimento humano</span> @endif
      <span class="muted">ordem {{ $step->sort_order }}</span>
    </div>
    <form method="POST" action="{{ route('admin.workspaces.flow.steps.destroy',[$workspace,$step]) }}" onsubmit="return confirm('Remover etapa e suas opções?')">
      @csrf @method('DELETE')
      <button class="btn sm danger" type="submit">Remover etapa</button>
    </form>
  </div>

  <form method="POST" action="{{ route('admin.workspaces.flow.steps.update',[$workspace,$step]) }}" style="margin-top:10px">
    @csrf @method('PUT')
    <div class="row">
      <div><label>Título</label><input name="title" value="{{ $step->title }}"></div>
      <div><label>Ordem</label><input name="sort_order" type="number" value="{{ $step->sort_order }}"></div>
    </div>
    <label>Mensagem</label>
    <textarea name="message" rows="2" required>{{ $step->message }}</textarea>
    <div style="display:flex;gap:18px;flex-wrap:wrap;margin-top:8px">
      <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_start" value="1" style="width:auto" {{ $step->is_start?'checked':'' }}> Etapa inicial</label>
      <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_handover" value="1" style="width:auto" {{ $step->is_handover?'checked':'' }}> Encaminhar para atendente humano (libera digitação do cliente)</label>
    </div>
    <div style="margin-top:8px"><button class="btn sm gray" type="submit">Salvar etapa</button></div>
  </form>

  <hr style="border:none;border-top:1px solid #e5e7eb;margin:16px 0">
  <h4 style="margin:0 0 8px">Opções (botões)</h4>
  <table>
    <thead><tr><th style="width:80px">Ordem</th><th>Texto do botão</th><th>Resposta do sistema (ao clicar)</th><th>Próxima etapa</th><th style="width:170px">Ações</th></tr></thead>
    <tbody>
      @foreach($step->options as $opt)
      <tr>
        <td><input form="uopt{{ $opt->id }}" name="sort_order" type="number" value="{{ $opt->sort_order }}" style="width:70px"></td>
        <td><input form="uopt{{ $opt->id }}" name="label" value="{{ $opt->label }}" required></td>
        <td><textarea form="uopt{{ $opt->id }}" name="result_message" rows="2" placeholder="(opcional) mensagem exibida ao escolher">{{ $opt->result_message }}</textarea></td>
        <td>
          <select form="uopt{{ $opt->id }}" name="next_step_id">
            <option value="">-- Encerrar / sem próxima --</option>
            @foreach($workspace->flowSteps as $s)
              <option value="{{ $s->id }}" {{ $opt->next_step_id==$s->id?'selected':'' }}>#{{ $s->id }} {{ $s->title ?: mb_substr($s->message,0,30) }}</option>
            @endforeach
          </select>
        </td>
        <td class="actions">
          <form id="uopt{{ $opt->id }}" method="POST" action="{{ route('admin.workspaces.flow.options.update',[$workspace,$step,$opt]) }}">@csrf @method('PUT')</form>
          <button form="uopt{{ $opt->id }}" class="btn sm gray" type="submit">Salvar</button>
          <form method="POST" action="{{ route('admin.workspaces.flow.options.destroy',[$workspace,$step,$opt]) }}" onsubmit="return confirm('Remover opção?')">@csrf @method('DELETE')<button class="btn sm danger" type="submit">X</button></form>
        </td>
      </tr>
      @endforeach
      <tr>
        <form method="POST" action="{{ route('admin.workspaces.flow.options.store',[$workspace,$step]) }}">
          @csrf
          <td><input name="sort_order" type="number" value="0" style="width:70px"></td>
          <td><input name="label" placeholder="Texto do botão" required></td>
          <td><textarea name="result_message" rows="2" placeholder="Resposta ao clicar (opcional)"></textarea></td>
          <td>
            <select name="next_step_id">
              <option value="">-- Encerrar / sem próxima --</option>
              @foreach($workspace->flowSteps as $s)
                <option value="{{ $s->id }}">#{{ $s->id }} {{ $s->title ?: mb_substr($s->message,0,30) }}</option>
              @endforeach
            </select>
          </td>
          <td><button class="btn sm" type="submit">+ Adicionar</button></td>
        </form>
      </tr>
    </tbody>
  </table>
</div>
@endforeach

@if($workspace->flowSteps->isEmpty())
<div class="card"><span class="muted">Nenhuma etapa ainda. Crie a etapa inicial com a mensagem e as opções.</span></div>
@endif
@endsection
