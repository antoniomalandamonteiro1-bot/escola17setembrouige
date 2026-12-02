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
  <title>Criar Conta - <?= htmlspecialchars($appConfig['name']) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="icon" href="../assets/img/logo-colegio.jpg" type="image/jpeg">
  <script>window.APP_PUBLIC_URL = <?= json_encode($appConfig['url']) ?>;</script>
</head>
<body class="hd3-auth-bg">
  <div class="hd3-stage" style="width:100%;max-width:460px;">
    <div class="hd3-card hd3-auth-card">
      <div style="text-align:center;margin-bottom:20px;">
        <img src="../assets/img/logo-colegio.jpg" alt="Logótipo Colégio 17 de Setembro" class="hd3-logo-lg">
        <h2>Registo de Estudante</h2>
        <p style="color:#64748b;font-size:0.9rem;">Colégio Nº 14079 — 17 de Setembro • Uíge</p>
      </div>
      <div id="alertBox" class="alert alert-danger" style="display:none;"></div>
      <form id="regForm">
        <div class="form-group">
          <label for="nome">Nome Completo</label>
          <input type="text" id="nome" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" class="form-control" required>
        </div>
        <div class="form-group">
          <label for="classe_id">Classe</label>
          <select id="classe_id" class="form-control">
            <option value="1">10ª Classe</option>
            <option value="2" selected>11ª Classe</option>
            <option value="3">12ª Classe</option>
          </select>
        </div>
        <div class="form-group">
          <label for="password">Palavra-passe</label>
          <input type="password" id="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Concluir Registo</button>
      </form>
      <p style="text-align:center;margin-top:14px;font-size:0.9rem;">
        Já tens conta? <a href="login.php" style="color:var(--primary);font-weight:600;">Entrar</a> • <a href="../index.php" style="color:#64748b;">Início</a>
      </p>
    </div>
  </div>
  <script src="../assets/js/api-client.js"></script>
  <script>
    document.getElementById('regForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const alertBox = document.getElementById('alertBox');
      alertBox.style.display = 'none';
      try {
        const res = await ApiClient.post('/auth/register', {
          nome: document.getElementById('nome').value,
          email: document.getElementById('email').value,
          classe_id: document.getElementById('classe_id').value,
          password: document.getElementById('password').value,
        });
        localStorage.setItem('colegio17_token', res.data.token);
        window.location.href = `${ApiClient.baseUrl()}/${res.data.redirect}`;
      } catch (err) {
        alertBox.textContent = err.message;
        alertBox.style.display = 'block';
      }
    });
  </script>
</body>
</html>
