@extends('layouts.admin')
@section('header', $user->exists ? 'Editar usuário' : 'Novo usuário')
@section('content')
<div class="card" style="max-width:760px">
  <p class="muted" style="margin-top:0">Defina o perfil de acesso. A senha é armazenada com hash. Deixe a senha em branco ao editar para manter a atual.</p>
  <form method="POST" action="{{ $user->exists ? route('admin.users.update',$user) : route('admin.users.store') }}">
    @csrf
    @if($user->exists) @method('PUT') @endif
    <div class="row">
      <div><label>Nome</label><input name="name" value="{{ old('name',$user->name) }}" required></div>
      <div><label>E-mail</label><input name="email" type="email" value="{{ old('email',$user->email) }}" required></div>
    </div>
    <div class="row">
      <div><label>Senha {{ $user->exists ? '(deixe em branco para manter)' : '' }}</label><input name="password" type="password" {{ $user->exists ? '' : 'required' }}></div>
      <div>
        <label>Perfil</label>
        <select name="role">
          <option value="admin" {{ old('role',$user->role)=='admin'?'selected':'' }}>Administrador (acesso total)</option>
          <option value="attendant" {{ old('role',$user->role)=='attendant'?'selected':'' }}>Atendente (conversas/atendimento)</option>
        </select>
      </div>
    </div>
    <label style="display:flex;gap:8px;align-items:center;font-weight:normal;margin-top:10px"><input type="checkbox" name="is_active" value="1" style="width:auto" {{ old('is_active',$user->is_active ?? true)?'checked':'' }}> Usuário ativo</label>
    <div style="margin-top:16px;display:flex;gap:10px"><button class="btn" type="submit">Salvar</button><a class="btn gray" href="{{ route('admin.users.index') }}">Cancelar</a></div>
  </form>
</div>
@endsection
