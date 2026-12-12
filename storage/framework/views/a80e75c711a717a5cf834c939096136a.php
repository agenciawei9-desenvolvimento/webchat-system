<?php $__env->startSection('header','Dashboard'); ?>
<?php $__env->startSection('subtitle','Visão geral do atendimento, conversas e desempenho dos últimos 7 dias.'); ?>
<?php $__env->startSection('content'); ?>
<div class="grid">
  <div class="card stat"><div class="label">Workspaces</div><div class="value"><?php echo e($workspaces); ?></div><div class="hint">Canais/empresas configurados</div></div>
  <div class="card stat"><div class="label">Conversas</div><div class="value"><?php echo e($conversations); ?></div><div class="hint">Total de atendimentos iniciados</div></div>
  <div class="card stat warn"><div class="label">Aguardando atendente</div><div class="value"><?php echo e($waiting); ?></div><div class="hint">Clientes pedindo atendimento humano</div></div>
  <div class="card stat"><div class="label">Conversas abertas</div><div class="value"><?php echo e($openConversations); ?></div><div class="hint">Em andamento</div></div>
  <div class="card stat ok"><div class="label">Mensagens</div><div class="value"><?php echo e($messages); ?></div><div class="hint">Volume total registrado</div></div>
</div>

<div class="two">
  <div class="card">
    <h3 style="margin:0 0 6px">Atividade dos últimos 7 dias</h3>
    <p class="muted" style="margin:0 0 14px">Comparativo diário de conversas iniciadas e mensagens trocadas.</p>
    <canvas id="chart7" height="120"></canvas>
  </div>
  <div class="card">
    <h3 style="margin:0 0 6px">Distribuição</h3>
    <p class="muted" style="margin:0 0 14px">Status atual das conversas.</p>
    <canvas id="chartPie" height="180"></canvas>
    <div class="help" style="margin-top:14px">
      <h4>Como ler</h4>
      <ul>
        <li><strong>Aguardando atendente:</strong> cliente pediu humano e espera resposta.</li>
        <li><strong>Abertas:</strong> conversas em andamento.</li>
        <li><strong>Demais:</strong> histórico/encerradas.</li>
      </ul>
    </div>
  </div>
</div>

<div class="card">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap">
    <div>
      <h3 style="margin:0">Conversas recentes</h3>
      <p class="muted" style="margin:4px 0 0">Últimos contatos recebidos pelo link/fluxo.</p>
    </div>
    <a class="btn sm gray" href="<?php echo e(route('admin.conversations.index',['filter'=>'waiting'])); ?>">Ver aguardando atendente</a>
  </div>
  <table style="margin-top:10px">
    <thead><tr><th>Cliente</th><th>Telefone</th><th>Workspace</th><th>Status</th><th>Última msg</th><th></th></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <tr>
        <td><strong><?php echo e($c->client_name ?: '-'); ?></strong></td>
        <td><?php echo e($c->client_phone ?: '-'); ?></td>
        <td><?php echo e($c->workspace->name ?? '-'); ?></td>
        <td>
          <?php if($c->awaiting_agent): ?> <span class="badge orange">Aguardando atendente</span>
          <?php elseif($c->status==='open'): ?> <span class="badge green">Aberta</span>
          <?php else: ?> <span class="badge gray"><?php echo e($c->status); ?></span> <?php endif; ?>
        </td>
        <td><?php echo e(optional($c->last_message_at)->format('d/m/Y H:i')); ?></td>
        <td><a class="btn sm gray" href="<?php echo e(route('admin.conversations.show',$c)); ?>">Abrir</a></td>
      </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <tr><td colspan="6" class="muted">Nenhuma conversa ainda. Gere um link e envie pelo WhatsApp para iniciar.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="card">
  <h3 style="margin-top:0">Como o sistema funciona</h3>
  <div class="help">
    <ul>
      <li><strong>1. Workspace:</strong> cadastre a empresa/canal (nome, slug, cores). O slug vira a URL: <code>/slug/</code>.</li>
      <li><strong>2. Fluxo de opções:</strong> em “Workspaces &gt; Fluxo/Opções” crie etapas e botões. Cada botão pode mostrar uma resposta e levar à próxima etapa.</li>
      <li><strong>3. Atendimento humano:</strong> marque uma etapa como <em>“Encaminhar para atendente”</em> (ou crie opção que leva a ela). Quando o cliente chegar nela, a conversa entra em <strong>Aguardando atendente</strong> e o cliente passa a poder digitar mensagens.</li>
      <li><strong>4. Link WhatsApp:</strong> em “Gerar link WhatsApp” gere o link com <code>auth</code> (nome/telefone/token). Cole no texto automático do WhatsApp.</li>
      <li><strong>5. Notificações:</strong> o sino no topo mostra quantas conversas aguardam atendente. Abra “Conversas” e responda.</li>
    </ul>
  </div>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = <?php echo json_encode($chartLabels, 15, 512) ?>;
new Chart(document.getElementById('chart7'), {
  type:'line',
  data:{labels, datasets:[
    {label:'Conversas', data:<?php echo json_encode($chartConversations, 15, 512) ?>, borderColor:'#2563eb', backgroundColor:'rgba(37,99,235,.12)', tension:.35, fill:true},
    {label:'Mensagens', data:<?php echo json_encode($chartMessages, 15, 512) ?>, borderColor:'#16a34a', backgroundColor:'rgba(22,163,74,.10)', tension:.35, fill:true}
  ]},
  options:{responsive:true, plugins:{legend:{position:'bottom'}}, scales:{y:{beginAtZero:true, ticks:{precision:0}}}}
});
new Chart(document.getElementById('chartPie'), {
  type:'doughnut',
  data:{labels:['Aguardando atendente','Abertas (sem espera)','Outras'], datasets:[{data:[<?php echo e($waiting); ?>, <?php echo e(max($openConversations-$waiting,0)); ?>, <?php echo e(max($conversations-$openConversations,0)); ?>], backgroundColor:['#f59e0b','#22c55e','#cbd5e1']}]},
  options:{plugins:{legend:{position:'bottom'}}}
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>