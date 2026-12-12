<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $__env->yieldContent('title', 'Painel'); ?> - WebChat</title>
  <style>
    :root{--bg:#f3f5f9;--card:#fff;--text:#1f2937;--muted:#6b7280;--primary:#0f4c81;--primary2:#0b3a63;--line:#e5e7eb;--danger:#dc2626;--ok:#16a34a;--warn:#d97706;}
    *{box-sizing:border-box} body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:var(--bg);color:var(--text);}
    .layout{display:flex;min-height:100vh}
    .side{width:260px;background:linear-gradient(180deg,#0f172a,#111827);color:#fff;padding:22px 16px;position:sticky;top:0;height:100vh}
    .brand{display:flex;align-items:center;gap:10px;margin-bottom:24px}
    .brand .logo{width:38px;height:38px;border-radius:10px;background:#1d4ed8;display:flex;align-items:center;justify-content:center;font-weight:800}
    .brand h2{margin:0;font-size:18px} .brand small{display:block;color:#94a3b8;font-size:12px;margin-top:2px}
    .nav a{display:flex;justify-content:space-between;align-items:center;color:#cbd5e1;text-decoration:none;padding:10px 12px;border-radius:10px;margin-bottom:4px;font-size:14px}
    .nav a:hover,.nav a.active{background:rgba(255,255,255,.08);color:#fff}
    .nav .section{margin:14px 8px 6px;font-size:11px;color:#94a3b8;text-transform:uppercase;letter-spacing:.06em}
    .pill{background:#ef4444;color:#fff;border-radius:999px;padding:2px 8px;font-size:11px;font-weight:700}
    .main{flex:1;min-width:0}
    .header{background:#fff;border-bottom:1px solid var(--line);padding:14px 24px;display:flex;justify-content:space-between;align-items:center;gap:16px;position:sticky;top:0;z-index:5}
    .header .title h1{margin:0;font-size:22px} .header .title p{margin:4px 0 0;color:var(--muted);font-size:13px}
    .userbox{display:flex;align-items:center;gap:14px}
    .notif{position:relative;text-decoration:none;font-size:20px}
    .notif .count{position:absolute;top:-6px;right:-8px;background:#ef4444;color:#fff;font-size:10px;border-radius:999px;padding:2px 5px;min-width:18px;text-align:center}
    .user{display:flex;align-items:center;gap:10px;padding-left:14px;border-left:1px solid var(--line)}
    .avatar{width:36px;height:36px;border-radius:50%;background:#dbeafe;color:#1e40af;display:flex;align-items:center;justify-content:center;font-weight:700}
    .user .meta{line-height:1.2} .user .meta strong{display:block;font-size:14px} .user .meta span{font-size:12px;color:var(--muted)}
    .content{padding:24px}
    .card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:20px;margin-bottom:18px;box-shadow:0 1px 2px rgba(0,0,0,.03)}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:16px;margin-bottom:18px}
    .stat{padding:18px} .stat .label{color:var(--muted);font-size:13px;margin-bottom:6px} .stat .value{font-size:30px;font-weight:800;color:#0f172a}
    .stat .hint{font-size:12px;color:var(--muted);margin-top:6px}
    .stat.warn .value{color:#b45309} .stat.ok .value{color:#166534}
    table{width:100%;border-collapse:collapse} th,td{padding:11px 10px;border-bottom:1px solid var(--line);text-align:left;font-size:14px;vertical-align:top}
    th{color:var(--muted);font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.04em}
    .btn{display:inline-flex;align-items:center;gap:6px;background:var(--primary);color:#fff;padding:10px 15px;border-radius:10px;text-decoration:none;border:none;cursor:pointer;font-size:14px;font-weight:600}
    .btn:hover{background:var(--primary2)}
    .btn.sm{padding:7px 10px;font-size:12px;border-radius:8px}
    .btn.gray{background:#475569}.btn.gray:hover{background:#334155}
    .btn.danger{background:var(--danger)} .btn.light{background:#eef2f7;color:#1f2937}
    input,select,textarea{width:100%;padding:10px 12px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px;background:#fff}
    input:focus,select:focus,textarea:focus{outline:2px solid #bfdbfe;border-color:#60a5fa}
    label{display:block;margin:10px 0 6px;font-size:13px;color:#374151;font-weight:600}
    .row{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    .alert{padding:12px 14px;border-radius:10px;margin-bottom:14px;background:#ecfdf5;color:#166534;border:1px solid #bbf7d0}
    .alert.err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
    .muted{color:var(--muted);font-size:13px}
    .badge{display:inline-block;padding:4px 9px;border-radius:999px;font-size:11px;font-weight:700;background:#dbeafe;color:#1e40af}
    .badge.green{background:#dcfce7;color:#166534}.badge.red{background:#fee2e2;color:#991b1b}.badge.gray{background:#e5e7eb;color:#374151}.badge.orange{background:#fef3c7;color:#92400e}
    .actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .two{display:grid;grid-template-columns:2fr 1fr;gap:18px}
    .help{background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;padding:14px;font-size:13px;color:#475569;line-height:1.7}
    .help h4{margin:0 0 8px;color:#1f2937}
    .help ul{margin:6px 0 0 18px;padding:0}
    @media(max-width:1000px){.two{grid-template-columns:1fr}}
    @media(max-width:800px){.layout{flex-direction:column}.side{width:100%;height:auto;position:relative}.row{grid-template-columns:1fr}.header{flex-direction:column;align-items:flex-start}.userbox{width:100%;justify-content:space-between}}
  </style>
  <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>
<div class="layout">
  <aside class="side">
    <div class="brand">
      <div class="logo">WC</div>
      <div><h2>WebChat</h2><small>Painel de atendimento</small></div>
    </div>
    <nav class="nav">
      <div class="section">Geral</div>
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard')?'active':''); ?>"><span>Dashboard</span></a>
      <a href="<?php echo e(route('admin.conversations.index')); ?>" class="<?php echo e(request()->routeIs('admin.conversations.*')?'active':''); ?>">
        <span>Conversas</span>
        <span class="pill" id="sideWait" style="<?php echo e(($waitingCount ?? 0) > 0 ? '' : 'display:none'); ?>"><?php echo e($waitingCount ?? 0); ?></span>
      </a>
      <a href="<?php echo e(route('admin.links.index')); ?>" class="<?php echo e(request()->routeIs('admin.links.*')?'active':''); ?>"><span>Gerar link WhatsApp</span></a>

      <?php if(($adminUser->role ?? '') === 'admin'): ?>
      <div class="section">Configuração</div>
      <a href="<?php echo e(route('admin.workspaces.index')); ?>" class="<?php echo e(request()->routeIs('admin.workspaces.*')?'active':''); ?>"><span>Workspaces / Fluxos</span></a>
      <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*')?'active':''); ?>"><span>Usuários & Permissões</span></a>
      <?php endif; ?>
    </nav>
    <div style="margin-top:30px;padding:14px;background:rgba(255,255,255,.05);border-radius:12px;font-size:12px;color:#94a3b8;line-height:1.6">
      <strong style="color:#e2e8f0;display:block;margin-bottom:4px">Dica</strong>
      Conversas com <span style="color:#fca5a5">Aguardando atendente</span> precisam de resposta no menu Conversas.
    </div>
  </aside>

  <div class="main">
    <header class="header">
      <div class="title">
        <h1><?php echo $__env->yieldContent('header'); ?></h1>
        <p><?php echo $__env->yieldContent('subtitle','Gerencie o atendimento e os fluxos do webchat.'); ?></p>
      </div>
      <div class="userbox">
        <a class="notif" href="<?php echo e(route('admin.conversations.index',['filter'=>'waiting'])); ?>" title="Conversas aguardando atendimento">
          🔔
          <span class="count" id="topWait" style="<?php echo e(($waitingCount ?? 0) > 0 ? '' : 'display:none'); ?>"><?php echo e($waitingCount ?? 0); ?></span>
        </a>
        <div class="user">
          <div class="avatar"><?php echo e(strtoupper(mb_substr($adminUser->name ?? 'U',0,1))); ?></div>
          <div class="meta">
            <strong><?php echo e($adminUser->name ?? 'Usuário'); ?></strong>
            <span><?php echo e($adminUser->email ?? ''); ?> · <?php echo e(($adminUser->role ?? '')==='admin' ? 'Administrador' : 'Atendente'); ?></span>
          </div>
        </div>
        <form method="POST" action="<?php echo e(route('admin.logout')); ?>" style="margin:0">
          <?php echo csrf_field(); ?>
          <button class="btn sm gray" type="submit">Sair</button>
        </form>
      </div>
    </header>

    <div class="content">
      <?php if(session('ok')): ?> <div class="alert"><?php echo e(session('ok')); ?></div> <?php endif; ?>
      <?php if($errors->any()): ?> <div class="alert err"><?php echo e($errors->first()); ?></div> <?php endif; ?>
      <?php echo $__env->yieldContent('content'); ?>
    </div>
  </div>
</div>
<script>
  async function refreshWait(){
    try{
      const r = await fetch("<?php echo e(route('admin.notifications.count')); ?>", {headers:{'Accept':'application/json'}});
      const j = await r.json();
      const n = Number(j.waiting||0);
      ['topWait','sideWait'].forEach(id=>{ const el=document.getElementById(id); if(el){ el.textContent=n; el.style.display = n>0 ? '' : 'none'; } });
    }catch(e){}
  }
  setInterval(refreshWait, 15000);
  refreshWait();
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/layouts/admin.blade.php ENDPATH**/ ?>