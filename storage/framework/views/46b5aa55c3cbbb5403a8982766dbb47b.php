<?php $__env->startSection('header','Fluxo de opções - ' . $workspace->name); ?>
<?php $__env->startSection('actions'); ?><a class="btn gray" href="<?php echo e(route('admin.workspaces.index')); ?>">Voltar</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
  <p class="muted" style="margin-top:0;line-height:1.6">
    Monte o atendimento por <strong>etapas</strong> e <strong>opções (botões)</strong>. O cliente clica numa opção e o sistema envia a resposta configurada e avança para a próxima etapa.
    Variáveis: <code>{nome}</code>, <code>{telefone}</code>, <code>{empresa}</code>. Marque a etapa inicial.
  </p>
</div>

<div class="card">
  <h3 style="margin-top:0">Nova etapa</h3>
  <form method="POST" action="<?php echo e(route('admin.workspaces.flow.steps.store',$workspace)); ?>">
    <?php echo csrf_field(); ?>
    <div class="row">
      <div><label>Título (interno)</label><input name="title" placeholder="Ex: Menu inicial"></div>
      <div><label>Ordem</label><input name="sort_order" type="number" value="0"></div>
    </div>
    <label>Mensagem da etapa (o que o sistema mostra)</label>
    <textarea name="message" rows="3" required placeholder="Olá {nome}! Escolha uma opção:"></textarea>
    <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_start" value="1" style="width:auto"> Etapa inicial</label>
    <div style="margin-top:10px"><button class="btn" type="submit">Adicionar etapa</button></div>
  </form>
</div>

<?php $__currentLoopData = $workspace->flowSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<div class="card">
  <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap">
    <div>
      <strong>#<?php echo e($step->id); ?> <?php echo e($step->title ?: 'Etapa'); ?></strong>
      <?php if($step->is_start): ?> <span class="badge">Inicial</span> <?php endif; ?>
      <span class="muted">ordem <?php echo e($step->sort_order); ?></span>
    </div>
    <form method="POST" action="<?php echo e(route('admin.workspaces.flow.steps.destroy',[$workspace,$step])); ?>" onsubmit="return confirm('Remover etapa?')">
      <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
      <button class="btn sm danger" type="submit">Remover etapa</button>
    </form>
  </div>

  <form method="POST" action="<?php echo e(route('admin.workspaces.flow.steps.update',[$workspace,$step])); ?>" style="margin-top:10px">
    <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
    <div class="row">
      <div><label>Título</label><input name="title" value="<?php echo e($step->title); ?>"></div>
      <div><label>Ordem</label><input name="sort_order" type="number" value="<?php echo e($step->sort_order); ?>"></div>
    </div>
    <label>Mensagem</label>
    <textarea name="message" rows="2" required><?php echo e($step->message); ?></textarea>
    <label style="display:flex;gap:8px;align-items:center;font-weight:normal"><input type="checkbox" name="is_start" value="1" style="width:auto" <?php echo e($step->is_start?'checked':''); ?>> Etapa inicial</label>
    <div style="margin-top:8px"><button class="btn sm gray" type="submit">Salvar etapa</button></div>
  </form>

  <hr style="border:none;border-top:1px solid #e5e7eb;margin:14px 0">
  <h4 style="margin:0 0 8px">Opções (botões)</h4>
  <table>
    <thead><tr><th>Ordem</th><th>Texto do botão</th><th>Resposta do sistema (ao clicar)</th><th>Próxima etapa</th><th>Ações</th></tr></thead>
    <tbody>
      <?php $__currentLoopData = $step->options; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td style="width:80px"><input form="uopt<?php echo e($opt->id); ?>" name="sort_order" type="number" value="<?php echo e($opt->sort_order); ?>"></td>
        <td><input form="uopt<?php echo e($opt->id); ?>" name="label" value="<?php echo e($opt->label); ?>" required></td>
        <td><textarea form="uopt<?php echo e($opt->id); ?>" name="result_message" rows="2" placeholder="(opcional) mensagem exibida ao escolher"><?php echo e($opt->result_message); ?></textarea></td>
        <td>
          <select form="uopt<?php echo e($opt->id); ?>" name="next_step_id">
            <option value="">-- Encerrar / sem próxima --</option>
            <?php $__currentLoopData = $workspace->flowSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($s->id); ?>" <?php echo e($opt->next_step_id==$s->id?'selected':''); ?>>#<?php echo e($s->id); ?> <?php echo e($s->title ?: mb_substr($s->message,0,30)); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
        </td>
        <td class="actions">
          <form id="uopt<?php echo e($opt->id); ?>" method="POST" action="<?php echo e(route('admin.workspaces.flow.options.update',[$workspace,$step,$opt])); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?></form>
          <button form="uopt<?php echo e($opt->id); ?>" class="btn sm gray" type="submit">Salvar</button>
          <form method="POST" action="<?php echo e(route('admin.workspaces.flow.options.destroy',[$workspace,$step,$opt])); ?>" onsubmit="return confirm('Remover opção?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm danger" type="submit">X</button></form>
        </td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <form method="POST" action="<?php echo e(route('admin.workspaces.flow.options.store',[$workspace,$step])); ?>">
          <?php echo csrf_field(); ?>
          <td><input name="sort_order" type="number" value="0" style="width:70px"></td>
          <td><input name="label" placeholder="Texto do botão" required></td>
          <td><textarea name="result_message" rows="2" placeholder="Resposta ao clicar (opcional)"></textarea></td>
          <td>
            <select name="next_step_id">
              <option value="">-- Encerrar / sem próxima --</option>
              <?php $__currentLoopData = $workspace->flowSteps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($s->id); ?>">#<?php echo e($s->id); ?> <?php echo e($s->title ?: mb_substr($s->message,0,30)); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </td>
          <td><button class="btn sm" type="submit">+ Adicionar</button></td>
        </form>
      </tr>
    </tbody>
  </table>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

<?php if($workspace->flowSteps->isEmpty()): ?>
<div class="card"><span class="muted">Nenhuma etapa ainda. Crie a etapa inicial com a mensagem e as opções.</span></div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/flows/index.blade.php ENDPATH**/ ?>