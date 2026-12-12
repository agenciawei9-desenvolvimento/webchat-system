@extends('layouts.admin')
@section('header', $workspace->exists ? 'Editar workspace' : 'Novo workspace')
@section('subtitle','Defina os dados do canal e as mensagens padrão.')
@section('content')
<div class="card" style="max-width:900px">
  <form method="POST" action="{{ $workspace->exists ? route('admin.workspaces.update',$workspace) : route('admin.workspaces.store') }}">
    @csrf
    @if($workspace->exists) @method('PUT') @endif
    <div class="row">
      <div>
        <label>Nome da empresa/workspace</label>
        <input name="name" value="{{ old('name',$workspace->name) }}" required placeholder="Ex: Agência Wei9">
        <div class="muted" style="margin-top:4px">Nome exibido no topo do chat.</div>
      </div>
      <div>
        <label>Slug (URL) - deixe vazio para gerar</label>
        <input name="slug" value="{{ old('slug',$workspace->slug) }}" placeholder="Ex: 0dcb5594">
        <div class="muted" style="margin-top:4px">URL: {{ url('/') }}/<strong>slug</strong>/?auto_inicio=1&auth=...</div>
      </div>
    </div>
    <label>Mensagem de boas-vindas (fallback quando não há fluxo)</label>
    <textarea name="welcome_message" rows="3">{{ old('welcome_message',$workspace->welcome_message) }}</textarea>
    <label>Mensagem automática (fallback quando abre por link e não há fluxo)</label>
    <textarea name="auto_start_message" rows="3">{{ old('auto_start_message',$workspace->auto_start_message) }}</textarea>
    <div class="muted">Variáveis disponíveis: <code>{nome}</code>, <code>{telefone}</code>, <code>{empresa}</code>. O atendimento principal é controlado pelo <strong>Fluxo/Opções</strong>.</div>
    <div class="row">
      <div>
        <label>Cor primária</label>
        <input name="primary_color" value="{{ old('primary_color',$workspace->primary_color ?: '#0f4c81') }}">
      </div>
      <div>
        <label>Webhook URL (opcional, integração futura)</label>
        <input name="webhook_url" value="{{ old('webhook_url',$workspace->webhook_url) }}" placeholder="https://...">
      </div>
    </div>
    <label style="display:flex;align-items:center;gap:8px;margin-top:14px;font-weight:normal">
      <input type="checkbox" name="is_active" value="1" style="width:auto" {{ old('is_active',$workspace->is_active ?? true) ? 'checked' : '' }}> Workspace ativo (desmarque para desativar o link)
    </label>
    <div style="margin-top:18px;display:flex;gap:10px">
      <button class="btn" type="submit">Salvar workspace</button>
      <a class="btn gray" href="{{ route('admin.workspaces.index') }}">Cancelar</a>
    </div>
  </form>
</div>
@endsection
