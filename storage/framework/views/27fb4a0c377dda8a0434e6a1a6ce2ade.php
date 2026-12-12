<?php $__env->startSection('header','Usuários'); ?>
<?php $__env->startSection('subtitle','Gerencie quem pode acessar o painel e o nível de permissão.'); ?>
<?php $__env->startSection('actions'); ?><a class="btn" href="<?php echo e(route('admin.users.create')); ?>">+ Novo usuário</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <p class="muted" style="margin-top:0;line-height:1.6">Cadastre os usuários que podem acessar o painel. <strong>Administrador</strong>: acesso total (workspaces, fluxo, links, usuários e conversas). <strong>Atendente</strong>: acesso às conversas e links para atender clientes (sem gerenciar configurações/usuários).</p>
  <table>
    <thead><tr><th>Nome</th><th>E-mail</th><th>Perfil</th><th>Status</th><th style="width:180px">Ações</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><strong><?php echo e($u->name); ?></strong><?php if(($adminUser->id ?? null)===$u->id): ?> <span class="muted">(você)</span><?php endif; ?></td>
        <td><?php echo e($u->email); ?></td>
        <td><?php if($u->role==='admin'): ?><span class="badge blue">Administrador</span><?php else: ?> <span class="badge gray">Atendente</span><?php endif; ?></td>
        <td><?php if($u->is_active): ?><span class="badge green">Ativo</span><?php else: ?> <span class="badge red">Inativo</span><?php endif; ?></td>
        <td class="actions">
          <a class="btn sm gray" href="<?php echo e(route('admin.users.edit',$u)); ?>">Editar</a>
          <form method="POST" action="<?php echo e(route('admin.users.destroy',$u)); ?>" onsubmit="return confirm('Remover este usuário?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm danger" type="submit">Excluir</button></form>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="muted">Nenhum usuário cadastrado.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/users/index.blade.php ENDPATH**/ ?>