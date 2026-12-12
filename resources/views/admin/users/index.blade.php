@extends('layouts.admin')
@section('header','Usuários')
@section('subtitle','Gerencie quem pode acessar o painel e o nível de permissão.')
@section('actions')<a class="btn" href="{{ route('admin.users.create') }}">+ Novo usuário</a>@endsection
@section('content')
<div class="card">
  <p class="muted" style="margin-top:0;line-height:1.6">Cadastre os usuários que podem acessar o painel. <strong>Administrador</strong>: acesso total (workspaces, fluxo, links, usuários e conversas). <strong>Atendente</strong>: acesso às conversas e links para atender clientes (sem gerenciar configurações/usuários).</p>
  <table>
    <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th style="width:180px">Ações</th></tr></thead>
    <tbody>
      @forelse($users as $u)
      <tr>
        <td><strong>{{ $u->name }}</strong>@if(($adminUser->id ?? null)===$u->id) <span class="muted">(você)</span>@endif</td>
        <td>{{ $u->email }}</td>
        <td>@if($u->role==='admin')<span class="badge blue">Administrador</span>@else <span class="badge gray">Atendente</span>@endif</td>
        <td>@if($u->is_active)<span class="badge green">Ativo</span>@else <span class="badge red">Inativo</span>@endif</td>
        <td class="actions">
          <a class="btn sm gray" href="{{ route('admin.users.edit',$u) }}">Editar</a>
          <form method="POST" action="{{ route('admin.users.destroy',$u) }}" onsubmit="return confirm('Remover este usuário?')">@csrf @method('DELETE')<button class="btn sm danger" type="submit">Excluir</button></form>
        </td>
      </tr>
      @empty
      <tr><td colspan="5" class="muted">Nenhum usuário cadastrado.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
