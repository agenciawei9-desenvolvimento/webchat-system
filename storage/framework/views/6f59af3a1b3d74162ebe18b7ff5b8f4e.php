<?php $__env->startSection('header','Workspaces'); ?>
<?php $__env->startSection('subtitle','Cadastre os canais/empresas e configure o fluxo de atendimento de cada um.'); ?>
<?php $__env->startSection('actions'); ?><a class="btn" href="<?php echo e(route('admin.workspaces.create')); ?>">+ Novo workspace</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card help" style="margin-bottom:18px">
  <h4>O que é um workspace?</h4>
  <ul>
    <li>Cada workspace representa uma empresa/canal de atendimento (ex.: Agência Wei9).</li>
    <li>O <strong>slug</strong> define a URL do chat: <code><?php echo e(url('/')); ?>/seu-slug/?auto_inicio=1&auth=...</code></li>
    <li>Em <strong>Fluxo/Opções</strong> você monta as perguntas e botões que o cliente verá.</li>
  </ul>
</div>
<div class="card">
  <table>
    <thead><tr><th>Nome</th><th>Slug / Link base</th><th>Cor</th><th>Status</th><th style="width:280px">Ações</th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $workspaces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><strong><?php echo e($w->name); ?></strong></td>
        <td><code>/<?php echo e($w->slug); ?>/?auto_inicio=1&auth=...</code><div class="muted"><?php echo e(url('/'.$w->slug)); ?></div></td>
        <td><span style="display:inline-block;width:14px;height:14px;border-radius:3px;background:<?php echo e($w->primary_color); ?>;vertical-align:middle;border:1px solid #e5e7eb"></span> <?php echo e($w->primary_color); ?></td>
        <td><?php if($w->is_active): ?><span class="badge green">Ativo</span><?php else: ?> <span class="badge gray">Inativo</span><?php endif; ?></td>
        <td class="actions">
          <a class="btn sm" href="<?php echo e(route('admin.workspaces.flow',$w)); ?>">Fluxo/Opções</a>
          <a class="btn sm gray" href="<?php echo e(route('admin.workspaces.edit',$w)); ?>">Editar</a>
          <form method="POST" action="<?php echo e(route('admin.workspaces.destroy',$w)); ?>" onsubmit="return confirm('Remover workspace?')">
            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
            <button class="btn sm danger" type="submit">Excluir</button>
          </form>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="5" class="muted">Nenhum workspace. Crie o primeiro.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/workspaces/index.blade.php ENDPATH**/ ?>