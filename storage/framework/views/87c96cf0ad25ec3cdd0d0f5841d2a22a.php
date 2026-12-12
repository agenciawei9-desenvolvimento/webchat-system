<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - WebChat</title>
  <style>
    *{box-sizing:border-box} body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:linear-gradient(135deg,#0f172a,#1e3a5f);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
    .box{background:#fff;padding:32px;border-radius:18px;width:100%;max-width:420px;box-shadow:0 20px 50px rgba(0,0,0,.25)}
    .brand{display:flex;align-items:center;gap:12px;margin-bottom:18px}
    .logo{width:44px;height:44px;border-radius:12px;background:#1d4ed8;color:#fff;display:flex;align-items:center;justify-content:center;font-weight:800}
    h1{margin:0;font-size:24px;color:#111827} p{margin:6px 0 0;color:#6b7280;font-size:14px}
    label{display:block;margin:12px 0 6px;font-size:13px;font-weight:600;color:#374151}
    input{width:100%;padding:12px;border:1px solid #cbd5e1;border-radius:10px;font-size:14px}
    button{width:100%;margin-top:18px;padding:12px;border:0;border-radius:10px;background:#0f4c81;color:#fff;font-size:15px;cursor:pointer;font-weight:700}
    button:hover{background:#0b3a63}
    .err{background:#fef2f2;color:#991b1b;padding:10px 12px;border-radius:10px;margin-bottom:12px;font-size:13px;border:1px solid #fecaca}
    .hint{margin-top:16px;font-size:12px;color:#6b7280;line-height:1.7;background:#f8fafc;padding:12px;border-radius:10px;border:1px solid #e5e7eb}
    code{background:#eef2f7;padding:1px 5px;border-radius:4px}
  </style>
</head>
<body>
  <div class="box">
    <div class="brand"><div class="logo">WC</div><div><h1>WebChat Painel</h1><p>Acesse para gerenciar atendimentos</p></div></div>
    <?php if($errors->any()): ?> <div class="err"><?php echo e($errors->first()); ?></div> <?php endif; ?>
    <form method="POST" action="<?php echo e(route('admin.login.post')); ?>">
      <?php echo csrf_field(); ?>
      <label>E-mail</label>
      <input type="email" name="email" value="<?php echo e(old('email','admin@local.test')); ?>" required autofocus>
      <label>Senha</label>
      <input type="password" name="password" required>
      <button type="submit">Entrar no painel</button>
    </form>
    <div class="hint">
      <strong>Acesso inicial:</strong><br>
      Admin: <code>admin@local.test</code> / <code>admin123</code><br>
      Atendente: <code>atendente@local.test</code> / <code>atendente123</code><br>
      <span style="color:#9ca3af">Altere/crie usuários em “Usuários & Permissões” após entrar.</span>
    </div>
  </div>
</body>
</html>
<?php /**PATH C:\Users\emers\OneDrive\Documentos\Projeto Padrão\webchat-system\resources\views/admin/login.blade.php ENDPATH**/ ?>