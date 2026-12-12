@extends('layouts.admin')
@section('header','Workspaces')
@section('subtitle','Cadastre os canais/empresas e configure o fluxo de atendimento de cada um.')
@section('actions')<a class="btn" href="{{ route('admin.workspaces.create') }}">+ Novo workspace</a>@endsection
@section('content')
<div class="card help" style="margin-bottom:18px">
  <h4>O que é um workspace?</h4>
  <ul>
    <li>Cada workspace representa uma empresa/canal de atendimento (ex.: Agência Wei9).</li>
    <li>O <strong>slug</strong> define a URL do chat: <code>{{ url('/') }}/seu-slug/?auto_inicio=1&auth=...</code></li>
    <li>Em <strong>Fluxo/Opções</strong> você monta as perguntas e botões que o cliente verá.</li>
  </ul>
</div>
<div class="card">
  <table>
    <thead><tr><th>Nome</th><th>Slug / Link base</th><th>Cor</th><th>Status</th><th style="width:280px">Ações</th></tr></thead>
    <tbody>
      @forelse($workspaces as $w)
      <tr>
        <td><strong>{{ $w->name }}</strong></td>
        <td><code>/{{ $w->slug }}/?auto_inicio=1&auth=...</code><div class="muted">{{ url('/'.$w->slug) }}</div></td>
        <td><span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:{{ $w->primary_color }};vertical-align:middle;border:1px solid #e5e7eb"></span> {{ $w->primary_color }}</td>
        <td>@if($w->is_active)<span class="badge green">Ativo</span>@else <span class="badge gray">Inativo</span>@endif</td>
        <td class="actions">
          <a class="btn sm" href="{{ route('admin.workspaces.flow',$w) }}">Fluxo/Opções</a>
          <a class="btn sm gray" href="{{ route('admin.workspaces.edit',$w) }}">Editar</a>
          <form method="POST" action="{{ route('admin.workspaces.destroy',$w) }}" onsubmit="return confirm('Remover workspace?')">
            @csrf @method('DELETE')
            <button class="btn sm danger" type="submit">Excluir</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="muted">Nenhum workspace. Crie o primeiro.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
