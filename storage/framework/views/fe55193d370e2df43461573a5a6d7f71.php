<?php $__env->startSection('header','Conversa #' . $conversation->id); ?>
<?php $__env->startSection('subtitle','Histórico completo e resposta ao cliente.'); ?>
<?php $__env->startSection('actions'); ?><a class="btn gray" href="<?php echo e(route('admin.conversations.index')); ?>">Voltar</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="two">
  <div class="card">
    <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap;margin-bottom:12px">
      <div>
        <h3 style="margin:0">Mensagens</h3>
        <p class="muted" style="margin:4px 0 0">O cliente vê suas respostas em tempo real na tela do chat.</p>
      </div>
      <div class="actions">
        <?php if($conversation->status==='open'): ?>
          <form method="POST" action="<?php echo e(route('admin.conversations.close',$conversation)); ?>"><?php echo csrf_field(); ?> <button class="btn sm gray" type="submit">Encerrar</button></form>
        <?php else: ?>
          <form method="POST" action="<?php echo e(route('admin.conversations.reopen',$conversation)); ?>"><?php echo csrf_field(); ?> <button class="btn sm gray" type="submit">Reabrir</button></form>
        <?php endif; ?>
      </div>
    </div>

    <div style="max-height:460px;overflow:auto;border:1px solid #e5e7eb;border-radius:12px;padding:14px;background:#f8fafc">
      <?php $__empty_1 = true; $__currentLoopData = $conversation->messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div style="margin-bottom:10px;display:flex;justify-content:<?php echo e($m->sender_type=='client' ? 'flex-end':'flex-start'); ?>">
          <div style="max-width:78%;padding:10px 12px;border-radius:12px;background:<?php echo e($m->sender_type=='client' ? '#dbeafe':'#ffffff'); ?>;border:1px solid #e5e7eb;box-shadow:0 1px 1px rgba(0,0,0,.03)">
            <div style="font-size:11px;color:#6b7280;margin-bottom:4px"><?php echo e($m->sender_name ?: $m->sender_type); ?> · <?php echo e($m->created_at->format('d/m H:i')); ?></div>
            <div style="white-space:pre-wrap;font-size:14px;line-height:1.45"><?php echo e($m->body); ?></div>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="muted">Nenhuma mensagem.</div>
      <?php endif; ?>
    </div>

    <form method="POST" action="<?php echo e(route('admin.conversations.reply',$conversation)); ?>" style="margin-top:14px">
      <?php echo csrf_field(); ?>
      <label>Responder ao cliente (atendimento humano)</label>
      <textarea name="body" rows="4" required placeholder="Digite a resposta para o cliente..."></textarea>
      <div style="margin-top:10px;display:flex;gap:10px;align-items:center">
        <button class="btn" type="submit">Enviar resposta</button>
        <span class="muted">Ao enviar, a conversa sai de "aguardando atendente".</span>
      </div>
    </form>
  </div>

  <div>
    <div class="card">
      <h3 style="margin-top:0">Detalhes</h3>
      <div style="font-size:14px;line-height:1.9">
        <div><strong>Cliente:</strong> <?php echo e($conversation->client_name ?: '-'); ?></div>
        <div><strong>Telefone:</strong> <?php echo e($conversation->client_phone ?: '-'); ?></div>
        <div><strong>Workspace:</strong> <?php echo e($conversation->workspace->name ?? '-'); ?></div>
        <div><strong>Modo:</strong> <?php if($conversation->chat_mode==='human'): ?><span class="badge blue">Humano</span><?php else: ?><span class="badge gray">Bot</span><?php endif; ?></div>
        <div><strong>Status:</strong>
          <?php if($conversation->awaiting_agent): ?> <span class="badge orange">Aguardando atendente</span>
          <?php elseif($conversation->status==='open'): ?> <span class="badge green">Aberta</span>
          <?php else: ?> <span class="badge gray">Fechada</span> <?php endif; ?>
        </div>
        <div><strong>Token emitido em:</strong> <?php echo e(optional($conversation->token_issued_at)->format('d/m/Y H:i:s') ?: '-'); ?></div>
        <div><strong>Última atividade:</strong> <?php echo e(optional($conversation->last_message_at)->format('d/m/Y H:i:s') ?: '-'); ?></div>
      </div>
    </div>
    <div class="card help">
      <h4>Quando usar</h4>
      <ul>
        <li>Se o status for <strong>Aguardando atendente</strong>, responda aqui.</li>
        <li>Quando a etapa do fluxo é de "atendimento humano", o cliente consegue digitar mensagens no chat.</li>
        <li>Use <strong>Encerrar</strong> quando o atendimento terminar.</li>
      </ul>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/conversations/show.blade.php ENDPATH**/ ?>