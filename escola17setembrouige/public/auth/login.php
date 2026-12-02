<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';
$appConfig = require ROOT_PATH . '/config/app.php';
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Entrar - <?= htmlspecialchars($appConfig['name']) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="icon" href="../assets/img/logo-colegio.jpg" type="image/jpeg">
  <script>window.APP_PUBLIC_URL = <?= json_encode($appConfig['url']) ?>;</script>
</head>
<body class="hd3-auth-bg">
  <div class="hd3-stage" style="width:100%;max-width:440px;">
    <div class="hd3-card hd3-auth-card">
      <div style="text-align:center;margin-bottom:22px;">
        <img src="../assets/img/logo-colegio.jpg" alt="Logótipo Colégio 17 de Setembro" class="hd3-logo-lg">
        <h2>Entrar na Plataforma</h2>
        <p style="color:#64748b;font-size:0.92rem;">Colégio Nº 14079 — 17 de Setembro • Uíge</p>
      </div>

      <div id="alertBox" class="alert alert-danger" style="display:none;"></div>

      <form id="loginForm">
        <div class="form-group">
          <label for="email">E-mail Institucional</label>
          <input type="email" id="email" class="form-control" value="aluno@colegio17.ao" required>
        </div>
        <div class="form-group">
          <label for="password">Palavra-passe</label>
          <input type="password" id="password" class="form-control" value="123456" required>
        </div>
        <button type="submit" id="btnSubmit" class="btn btn-primary" style="width:100%;">Entrar no Sistema</button>
      </form>

      <div style="margin-top:18px;padding-top:14px;border-top:1px solid #e2e8f0;font-size:0.85rem;color:#475569;">
        <strong>Contas de teste (senha: 123456):</strong><br>
        • Aluno: <code>aluno@colegio17.ao</code><br>
        • Professor: <code>professor@colegio17.ao</code><br>
        • Admin: <code>admin@colegio17.ao</code>
      </div>

      <p style="text-align:center;margin-top:16px;font-size:0.9rem;">
        Ainda não tens conta? <a href="register.php" style="color:var(--primary);font-weight:600;">Regista-te aqui</a> • <a href="../index.php" style="color:#64748b;">Início</a>
      </p>
    </div>
  </div>

  <script src="../assets/js/api-client.js"></script>
  <script>
    document.getElementById('loginForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const alertBox = document.getElementById('alertBox');
      const btn = document.getElementById('btnSubmit');
      alertBox.style.display = 'none';
      btn.disabled = true;
      btn.textContent = 'A autenticar...';

      try {
        const res = await ApiClient.post('/auth/login', {
          email: document.getElementById('email').value,
          password: document.getElementById('password').value,
        });
        localStorage.setItem('colegio17_token', res.data.token);
        window.location.href = `${ApiClient.baseUrl()}/${res.data.redirect}`;
      } catch (err) {
        alertBox.textContent = err.message;
        alertBox.style.display = 'block';
        btn.disabled = false;
        btn.textContent = 'Entrar no Sistema';
      }
    });
  </script>
</body>
</html>
