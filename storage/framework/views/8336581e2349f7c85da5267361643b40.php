<?php $__env->startSection('header','Conversas'); ?>
<?php $__env->startSection('subtitle','Acompanhe os atendimentos, veja quem aguarda atendente e responda no modo humano.'); ?>
<?php $__env->startSection('actions'); ?>
  <a class="btn sm <?php echo e(request('filter')==='waiting' ? '' : 'gray'); ?>" href="<?php echo e(route('admin.conversations.index',['filter'=>'waiting'])); ?>">Aguardando atendente (<?php echo e($waiting); ?>)</a>
  <a class="btn sm <?php echo e(request('filter')!=='waiting' ? '' : 'gray'); ?>" href="<?php echo e(route('admin.conversations.index')); ?>">Todas</a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <p class="muted" style="margin-top:0;line-height:1.6"><strong>Como funciona:</strong> quando o cliente escolhe uma opção que leva a uma etapa de “atendimento humano”, a conversa fica <span class="badge orange">Aguardando atendente</span> e o cliente pode digitar mensagens. Responda pela tela da conversa. Ao responder, o aviso de espera é removido.</p>
  <table>
    <thead><tr><th>Cliente</th><th>Telefone</th><th>Workspace</th><th>Modo</th><th>Status</th><th>Última msg</th><th></th></tr></thead>
    <tbody>
      <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><strong><?php echo e($c->client_name ?: '-'); ?></strong></td>
        <td><?php echo e($c->client_phone ?: '-'); ?></td>
        <td><?php echo e($c->workspace->name ?? '-'); ?></td>
        <td><?php if($c->chat_mode==='human'): ?> <span class="badge blue">Humano</span> <?php else: ?> <span class="badge gray">Bot</span> <?php endif; ?></td>
        <td>
          <?php if($c->awaiting_agent): ?> <span class="badge orange">Aguardando atendente</span>
          <?php elseif($c->status==='open'): ?> <span class="badge green">Aberta</span>
          <?php else: ?> <span class="badge gray">Fechada</span> <?php endif; ?>
        </td>
        <td><?php echo e(optional($c->last_message_at)->format('d/m/Y H:i')); ?></td>
        <td><a class="btn sm gray" href="<?php echo e(route('admin.conversations.show',$c)); ?>">Abrir</a></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="7" class="muted">Nenhuma conversa encontrada.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
  <div style="margin-top:12px"><?php echo e($conversations->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/conversations/index.blade.php ENDPATH**/ ?>