<?php $__env->startSection('header', $user->exists ? 'Editar usuário' : 'Novo usuário'); ?>
<?php $__env->startSection('content'); ?>
<div class="card" style="max-width:760px">
  <p class="muted" style="margin-top:0">Defina o perfil de acesso. A senha é armazenada com hash. Deixe a senha em branco ao editar para manter a atual.</p>
  <form method="POST" action="<?php echo e($user->exists ? route('admin.users.update',$user) : route('admin.users.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($user->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="row">
      <div><label>Nome</label><input name="name" value="<?php echo e(old('name',$user->name)); ?>" required></div>
      <div><label>E-mail</label><input name="email" type="email" value="<?php echo e(old('email',$user->email)); ?>" required></div>
    </div>
    <div class="row">
      <div><label>Senha <?php echo e($user->exists ? '(deixe em branco para manter)' : ''); ?></label><input name="password" type="password" <?php echo e($user->exists ? '' : 'required'); ?>></div>
      <div>
        <label>Perfil</label>
        <select name="role">
          <option value="admin" <?php echo e(old('role',$user->role)=='admin'?'selected':''); ?>>Administrador (acesso total)</option>
          <option value="attendant" <?php echo e(old('role',$user->role)=='attendant'?'selected':''); ?>>Atendente (conversas/atendimento)</option>
        </select>
      </div>
    </div>
    <label style="display:flex;gap:8px;align-items:center;font-weight:normal;margin-top:10px"><input type="checkbox" name="is_active" value="1" style="width:auto" <?php echo e(old('is_active',$user->is_active ?? true)?'checked':''); ?>> Usuário ativo</label>
    <div style="margin-top:16px;display:flex;gap:10px"><button class="btn" type="submit">Salvar</button><a class="btn gray" href="<?php echo e(route('admin.users.index')); ?>">Cancelar</a></div>
  </form>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/users/form.blade.php ENDPATH**/ ?>