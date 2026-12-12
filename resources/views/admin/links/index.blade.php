@extends('layouts.admin')
@section('header','Gerar link (WhatsApp automático)')
@section('subtitle','Gere o link no mesmo formato do Escallo para colar no texto automático do WhatsApp.')
@section('content')
<div class="card" style="max-width:980px">
  <div class="help" style="margin-bottom:14px">
    <h4>Como usar</h4>
    <ul>
      <li>Selecione o workspace, informe nome e telefone do cliente e clique em <strong>Gerar link</strong>.</li>
      <li>O sistema gera a URL no formato <code>/slug/?auto_inicio=1&amp;auth=&lt;base64url(json)&gt;</code> (igual ao link analisado).</li>
      <li>O <code>auth</code> carrega <code>nome</code>, <code>telefone</code>, <code>token</code> e <code>emitidoEm</code>, identificando o cliente automaticamente.</li>
      <li>Cole o link no texto automático do WhatsApp. Ao clicar, o cliente cai no fluxo de opções configurado.</li>
    </ul>
  </div>
  <form method="POST" action="{{ route('admin.links.generate') }}">
    @csrf
    <div class="row">
      <div>
        <label>Workspace</label>
        <select name="workspace_id" required>
          <option value="">Selecione...</option>
          @foreach($workspaces as $w)
            <option value="{{ $w->id }}" {{ old('workspace_id')==$w->id ? 'selected':'' }}>{{ $w->name }} (/{{ $w->slug }})</option>
          @endforeach
        </select>
      </div>
      <div>
        <label>Telefone do cliente (DDD + número)</label>
        <input name="phone" value="{{ old('phone') }}" placeholder="31984584233" required>
      </div>
    </div>
    <label>Nome do cliente</label>
    <input name="name" value="{{ old('name') }}" placeholder="Nome do cliente" required>
    <div style="margin-top:16px"><button class="btn" type="submit">Gerar link</button></div>
  </form>
</div>

@if($generated)
<div class="card" style="max-width:980px">
  <h3 style="margin-top:0">Link gerado ({{ $generated['workspace'] }})</h3>
  <label>Link do webchat (cole no WhatsApp)</label>
  <textarea rows="3" readonly onclick="this.select()">{{ $generated['link'] }}</textarea>
  <label>Texto pronto para WhatsApp</label>
  <textarea rows="3" readonly onclick="this.select()">Olá! Segue o link para iniciar seu atendimento: {{ $generated['link'] }}</textarea>
  <label>Link wa.me (abre WhatsApp com a mensagem pronta)</label>
  <textarea rows="2" readonly onclick="this.select()">{{ $generated['whatsapp'] }}</textarea>
  <p class="muted"><strong>Payload auth (decodificado):</strong></p>
  <pre style="background:#f8fafc;border:1px solid #e5e7eb;padding:12px;border-radius:8px;overflow:auto">{{ json_encode($generated['payload'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</pre>
</div>
@endif
@endsection
