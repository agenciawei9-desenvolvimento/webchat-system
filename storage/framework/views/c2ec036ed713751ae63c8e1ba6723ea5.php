<?php $__env->startSection('header','Gerar link (WhatsApp automático)'); ?>
<?php $__env->startSection('subtitle','Gere o link no mesmo formato do Escallo para colar no texto automático do WhatsApp.'); ?>
<?php $__env->startSection('content'); ?>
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
  <form method="POST" action="<?php echo e(route('admin.links.generate')); ?>">
    <?php echo csrf_field(); ?>
    <div class="row">
      <div>
        <label>Workspace</label>
        <select name="workspace_id" required>
          <option value="">Selecione...</option>
          <?php $__currentLoopData = $workspaces; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($w->id); ?>" <?php echo e(old('workspace_id')==$w->id ? 'selected':''); ?>><?php echo e($w->name); ?> (/<?php echo e($w->slug); ?>)</option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
      </div>
      <div>
        <label>Telefone do cliente (DDD + número)</label>
        <input name="phone" value="<?php echo e(old('phone')); ?>" placeholder="31984584233" required>
      </div>
    </div>
    <label>Nome do cliente</label>
    <input name="name" value="<?php echo e(old('name')); ?>" placeholder="Nome do cliente" required>
    <div style="margin-top:16px"><button class="btn" type="submit">Gerar link</button></div>
  </form>
</div>

<?php if($generated): ?>
<div class="card" style="max-width:980px">
  <h3 style="margin-top:0">Link gerado (<?php echo e($generated['workspace']); ?>)</h3>
  <label>Link do webchat (cole no WhatsApp)</label>
  <textarea rows="3" readonly onclick="this.select()"><?php echo e($generated['link']); ?></textarea>
  <label>Texto pronto para WhatsApp</label>
  <textarea rows="3" readonly onclick="this.select()">Olá! Segue o link para iniciar seu atendimento: <?php echo e($generated['link']); ?></textarea>
  <label>Link wa.me (abre WhatsApp com a mensagem pronta)</label>
  <textarea rows="2" readonly onclick="this.select()"><?php echo e($generated['whatsapp']); ?></textarea>
  <p class="muted"><strong>Payload auth (decodificado):</strong></p>
  <pre style="background:#f8fafc;border:1px solid #e5e7eb;padding:12px;border-radius:8px;overflow:auto"><?php echo e(json_encode($generated['payload'], JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)); ?></pre>
</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/links/index.blade.php ENDPATH**/ ?>