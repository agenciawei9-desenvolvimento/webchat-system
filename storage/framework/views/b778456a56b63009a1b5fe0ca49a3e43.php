<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="<?php echo e($workspace->primary_color); ?>">
  <title><?php echo e($workspace->name); ?> - Atendimento</title>
  <style>
    :root{--p: <?php echo e($workspace->primary_color ?: '#0f4c81'); ?>; --bg:#efeae2; --soft:#f7f7f8;}
    *{box-sizing:border-box} body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:var(--bg);height:100vh;display:flex;flex-direction:column}
    .head{background:linear-gradient(135deg,var(--p),#16324f);color:#fff;padding:14px 18px;display:flex;align-items:center;gap:12px;box-shadow:0 2px 10px rgba(0,0,0,.18)}
    .avatar{width:42px;height:42px;border-radius:50%;background:rgba(255,255,255,.18);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:18px}
    .head .name{font-weight:700;font-size:16px} .head .sub{font-size:12px;opacity:.9;margin-top:2px}
    .wrap{flex:1;max-width:980px;width:100%;margin:0 auto;display:flex;flex-direction:column;padding:14px;min-height:0}
    .msgs{flex:1;overflow:auto;padding:10px 6px;display:flex;flex-direction:column;gap:10px}
    .msg{max-width:78%;padding:10px 12px;border-radius:12px;line-height:1.45;font-size:14px;white-space:pre-wrap;word-wrap:break-word;box-shadow:0 1px 1px rgba(0,0,0,.08)}
    .msg.agent,.msg.system{align-self:flex-start;background:#fff;color:#1f2937;border-bottom-left-radius:4px}
    .msg.client{align-self:flex-end;background:#d9fdd3;color:#1f2937;border-bottom-right-radius:4px}
    .meta{font-size:11px;color:#667781;margin-bottom:4px}
    .options{padding:8px 0;display:flex;flex-direction:column;gap:8px}
    .opt-btn{background:#fff;border:1px solid #d1d5db;color:#0f3f66;padding:13px 14px;border-radius:12px;font-size:14px;font-weight:600;cursor:pointer;text-align:left;transition:.15s}
    .opt-btn:hover{background:#f8fafc;border-color:#9fb6c9}
    .opt-btn:disabled{opacity:.6;cursor:not-allowed}
    .start{background:#fff;border:1px solid #e5e7eb;border-radius:14px;padding:18px;margin:10px 0;box-shadow:0 1px 2px rgba(0,0,0,.04)}
    .start h3{margin:0 0 8px;font-size:17px}
    .start label{display:block;font-size:13px;margin:10px 0 4px;color:#374151;font-weight:600}
    .start input{width:100%;padding:11px 12px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px}
    .start button{margin-top:14px;background:var(--p);color:#fff;border:0;padding:11px 16px;border-radius:10px;cursor:pointer;font-weight:700}
    .bar{display:flex;gap:8px;padding:10px 0;align-items:flex-end}
    .bar textarea{flex:1;padding:12px 14px;border:1px solid #cbd5e1;border-radius:14px;font-size:14px;outline:none;resize:none;min-height:46px;max-height:140px;font-family:inherit;background:#fff}
    .bar button{background:var(--p);color:#fff;border:0;border-radius:14px;padding:12px 18px;font-weight:700;cursor:pointer;min-height:46px}
    .notice{font-size:12px;color:#6b7280;text-align:center;padding:6px}
    .statusline{font-size:12px;color:#475569;text-align:center;padding:4px 0 0}
    .end-note{font-size:13px;color:#6b7280;text-align:center;padding:10px}
    @media(max-width:600px){.msg{max-width:88%}.wrap{padding:10px}}
  </style>
</head>
<body>
  <div class="head">
    <div class="avatar"><?php echo e(strtoupper(mb_substr($workspace->name,0,1))); ?></div>
    <div>
      <div class="name"><?php echo e($workspace->name); ?></div>
      <div class="sub" id="headSub"><?php echo e(($chatMode ?? 'bot') === 'human' ? 'Atendimento com atendente' : 'Atendimento automático'); ?></div>
    </div>
  </div>

  <div class="wrap">
    <div id="msgs" class="msgs">
      <?php $__currentLoopData = $initialMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="msg <?php echo e($m->sender_type); ?>" data-id="<?php echo e($m->id); ?>">
          <div class="meta"><?php echo e($m->sender_name ?: ($m->sender_type=='client'?'Você':$workspace->name)); ?> · <?php echo e($m->created_at->format('H:i')); ?></div>
          <div class="body"><?php echo e($m->body); ?></div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <div id="startBox" class="start" style="<?php echo e($conversation ? 'display:none':''); ?>">
      <h3>Iniciar atendimento</h3>
      <div style="font-size:13px;color:#6b7280">Informe seus dados para começar o atendimento.</div>
      <label>Seu nome</label>
      <input id="startName" value="<?php echo e($auth['nome'] ?? ''); ?>" placeholder="Seu nome">
      <label>Seu WhatsApp/telefone</label>
      <input id="startPhone" value="<?php echo e($auth['telefone'] ?? ''); ?>" placeholder="DDD + número">
      <button id="startBtn" type="button">Começar</button>
    </div>

    <div id="options" class="options"></div>

    <div id="humanBar" class="bar" style="display:none">
      <textarea id="msgInput" placeholder="Digite sua mensagem..." rows="1"></textarea>
      <button id="sendBtn" type="button">Enviar</button>
    </div>
    <div id="statusline" class="statusline"></div>
    <div id="endNote" class="end-note" style="display:none">Atendimento finalizado. Se precisar, recarregue a página para recomeçar.</div>
    <div class="notice">Canal seguro de atendimento · <?php echo e($workspace->name); ?></div>
  </div>

<script>
(function(){
  const slug = <?php echo json_encode($workspace->slug, 15, 512) ?>;
  let token = <?php echo json_encode($conversation->client_token ?? null, 15, 512) ?>;
  let phone = <?php echo json_encode($conversation->client_phone ?? ($auth['telefone'] ?? null), 15, 512) ?>;
  let name = <?php echo json_encode($conversation->client_name ?? ($auth['nome'] ?? null), 15, 512) ?>;
  let lastId = <?php echo e($initialMessages->count() ? $initialMessages->last()->id : 0); ?>;
  let options = <?php echo json_encode($currentOptions ?? [], 15, 512) ?>;
  let chatMode = <?php echo json_encode($chatMode ?? ($conversation->chat_mode ?? 'bot'), 15, 512) ?>;

  const msgs = document.getElementById('msgs');
  const startBox = document.getElementById('startBox');
  const optionsEl = document.getElementById('options');
  const endNote = document.getElementById('endNote');
  const humanBar = document.getElementById('humanBar');
  const input = document.getElementById('msgInput');
  const statusline = document.getElementById('statusline');
  const headSub = document.getElementById('headSub');

  function esc(s){ return (s||'').replace(/[&<>"']/g, function(m){ return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'})[m]; }); }
  function addMsg(m){
    if(document.querySelector('[data-id="'+m.id+'"]')) return;
    const d=document.createElement('div');
    d.className='msg '+(m.sender_type||'agent');
    d.dataset.id=m.id;
    const who = m.sender_name || (m.sender_type==='client' ? 'Você' : <?php echo json_encode($workspace->name, 15, 512) ?>);
    d.innerHTML='<div class="meta">'+esc(who)+' · '+esc(m.created_at||'')+'</div><div class="body">'+esc(m.body)+'</div>';
    msgs.appendChild(d); msgs.scrollTop = msgs.scrollHeight; lastId = Math.max(lastId, Number(m.id||0));
  }
  function scrollBottom(){ msgs.scrollTop = msgs.scrollHeight; }
  function render(){
    optionsEl.innerHTML = '';
    if(!token || !phone){ humanBar.style.display='none'; endNote.style.display='none'; return; }
    if(chatMode === 'human'){
      humanBar.style.display='flex';
      endNote.style.display='none';
      statusline.textContent = 'Você está falando com um atendente. Pode digitar sua mensagem abaixo.';
      headSub.textContent = 'Atendimento com atendente';
      return;
    }
    humanBar.style.display='none';
    statusline.textContent = '';
    headSub.textContent = 'Atendimento automático';
    if(!options.length){ endNote.style.display = (lastId>0 ? 'block' : 'none'); return; }
    endNote.style.display='none';
    options.forEach(function(opt){
      const b = document.createElement('button');
      b.className='opt-btn'; b.type='button'; b.textContent = opt.label;
      b.addEventListener('click', function(){ choose(opt); });
      optionsEl.appendChild(b);
    });
  }
  scrollBottom();
  render();

  async function poll(){
    if(!token || !phone) return;
    try{
      const url = '/api/chat/' + encodeURIComponent(slug) + '/messages?token=' + encodeURIComponent(token) + '&phone=' + encodeURIComponent(phone) + '&after=' + lastId;
      const r = await fetch(url, {headers:{'Accept':'application/json'}});
      const j = await r.json();
      (j.messages||[]).forEach(addMsg);
      if(Array.isArray(j.options)) options = j.options;
      if(j.chat_mode) chatMode = j.chat_mode;
      render();
    }catch(e){}
  }
  setInterval(poll, 2500);

  document.getElementById('startBtn').addEventListener('click', async function(){
    const n = document.getElementById('startName').value.trim();
    const p = document.getElementById('startPhone').value.trim();
    if(!n || !p){ alert('Preencha nome e telefone.'); return; }
    const r = await fetch('/api/chat/' + encodeURIComponent(slug) + '/start', {
      method:'POST',
      headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':<?php echo json_encode(csrf_token(), 15, 512) ?>},
      body: JSON.stringify({name:n, phone:p})
    });
    const j = await r.json();
    if(j.ok){ token=j.token; phone=p.replace(/\D+/g,''); name=n; startBox.style.display='none'; if(j.options) options=j.options; if(j.chat_mode) chatMode=j.chat_mode; render(); poll(); }
    else { alert('Nao foi possivel iniciar.'); }
  });

  async function choose(opt){
    if(!token || !phone) return;
    Array.from(optionsEl.querySelectorAll('button')).forEach(b=>b.disabled=true);
    try{
      const r = await fetch('/api/chat/' + encodeURIComponent(slug) + '/message', {
        method:'POST',
        headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':<?php echo json_encode(csrf_token(), 15, 512) ?>},
        body: JSON.stringify({token, phone, name, option_id: opt.id})
      });
      const j = await r.json();
      if(j.ok){ if(Array.isArray(j.options)) options=j.options; if(j.chat_mode) chatMode=j.chat_mode; await poll(); render(); }
      else { alert(j.error || 'Erro'); render(); }
    }catch(e){ alert('Erro de conexão'); render(); }
  }

  async function send(){
    const body = input.value.trim();
    if(!body) return;
    if(!token || !phone){ alert('Inicie o atendimento primeiro.'); return; }
    input.value='';
    const r = await fetch('/api/chat/' + encodeURIComponent(slug) + '/message', {
      method:'POST',
      headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':<?php echo json_encode(csrf_token(), 15, 512) ?>},
      body: JSON.stringify({token, phone, name, body: body})
    });
    const j = await r.json().catch(()=>({}));
    if(r.ok && j.ok){ await poll(); }
    else { alert(j.error || 'Erro ao enviar.'); input.value = body; }
  }
  document.getElementById('sendBtn').addEventListener('click', send);
  input.addEventListener('keydown', function(e){ if(e.key==='Enter' && !e.shiftKey){ e.preventDefault(); send(); } });
})();
</script>
</body>
</html>
<?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/chat/show.blade.php ENDPATH**/ ?>