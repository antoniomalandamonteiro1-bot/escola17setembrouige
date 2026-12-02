<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use App\Core\Auth;
use App\Core\Database;

$user = Auth::user();
if (!$user) {
    header('Location: ../auth/login.php');
    exit;
}

$pdo = Database::getConnection();
$disciplinas = $pdo->query('SELECT * FROM disciplinas ORDER BY id ASC')->fetchAll();
$aulas = $pdo->query('SELECT a.*, d.nome AS disciplina_nome FROM aulas a JOIN disciplinas d ON d.id = a.disciplina_id ORDER BY a.id ASC')->fetchAll();
$quizzes = $pdo->query('SELECT q.*, d.nome AS disciplina_nome FROM quizzes q JOIN disciplinas d ON d.id = q.disciplina_id ORDER BY q.id ASC')->fetchAll();
$appConfig = require ROOT_PATH . '/config/app.php';
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Painel do Aluno - <?= htmlspecialchars($appConfig['name']) ?></title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <script>window.APP_PUBLIC_URL = <?= json_encode($appConfig['url']) ?>;</script>
  <link rel="icon" href="../assets/img/logo-colegio.jpg" type="image/jpeg">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <div style="display:flex;align-items:center;gap:12px;">
        <img src="../assets/img/logo-colegio.jpg" alt="Logo" class="hd3-logo-img">
        <div>
          <strong>Portal do Estudante</strong>
          <small style="display:block;color:#64748b;">Bem-vindo(a), <?= htmlspecialchars($user['nome']) ?></small>
        </div>
      </div>
      <div style="display:flex;gap:10px;align-items:center;">
        <a href="../index.php" class="btn btn-outline">Início</a>
        <a href="../auth/logout.php" class="btn btn-primary" onclick="localStorage.removeItem('colegio17_token')">Sair</a>
      </div>
    </div>
  </header>

  <main class="container hd3-stage" style="padding:30px 20px 60px;">
    <section style="margin-bottom:32px;">
      <h2 style="margin-bottom:14px;">Minhas Disciplinas</h2>
      <div class="grid-3">
        <?php foreach ($disciplinas as $d): ?>
          <div class="hd3-card">
            <div class="hd3-badge-3d" style="background:<?= htmlspecialchars($d['cor_destaque']) ?>;margin-bottom:12px;">
              <?= htmlspecialchars(substr($d['codigo'], 0, 3)) ?>
            </div>
            <h3><?= htmlspecialchars($d['nome']) ?></h3>
            <p style="color:#475569;font-size:0.92rem;margin-top:6px;"><?= htmlspecialchars((string) $d['descricao']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section style="margin-bottom:32px;">
      <h2 style="margin-bottom:14px;">Aulas Disponíveis</h2>
      <div class="grid-3">
        <?php foreach ($aulas as $a): ?>
          <div class="hd3-card">
            <span style="font-size:0.8rem;font-weight:700;color:var(--primary);"><?= htmlspecialchars($a['disciplina_nome']) ?> • <?= (int) $a['duracao_min'] ?> min</span>
            <h3 style="margin:6px 0 8px;"><?= htmlspecialchars($a['titulo']) ?></h3>
            <p style="color:#475569;font-size:0.9rem;margin-bottom:14px;"><?= htmlspecialchars((string) $a['resumo']) ?></p>
            <button class="btn btn-primary" onclick="marcarConcluida(<?= (int) $a['id'] ?>, this)">Marcar Aula Concluída</button>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section class="hd3-card" style="margin-top:24px;">
      <h2>🤖 Tutor IA — Colégio 17 de Setembro</h2>
      <p style="color:#475569;margin-bottom:14px;">Faz qualquer pergunta sobre as disciplinas (ex.: <em>Função quadrática</em>, <em>Leis de Newton</em>, <em>Mole</em>).</p>
      <div id="chatLog" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px;min-height:140px;max-height:320px;overflow-y:auto;margin-bottom:14px;white-space:pre-line;">
        <strong>Tutor IA:</strong> Olá <?= htmlspecialchars($user['nome']) ?>! Em que disciplina posso ajudar-te hoje?
      </div>
      <form id="tutorForm" style="display:flex;gap:10px;">
        <input type="text" id="tutorInput" class="form-control" placeholder="Escreve aqui a tua dúvida..." required>
        <button type="submit" class="btn btn-primary">Perguntar</button>
      </form>
    </section>
  </main>

  <script src="../assets/js/api-client.js"></script>
  <script>
    async function marcarConcluida(aulaId, btn) {
      btn.disabled = true;
      btn.textContent = 'A guardar...';
      try {
        const res = await ApiClient.post('/progresso/concluir', { aula_id: aulaId });
        btn.textContent = '✓ Concluída';
        btn.style.background = '#16a34a';
      } catch (err) {
        alert(err.message);
        btn.disabled = false;
        btn.textContent = 'Marcar Aula Concluída';
      }
    }

    document.getElementById('tutorForm').addEventListener('submit', async (e) => {
      e.preventDefault();
      const input = document.getElementById('tutorInput');
      const log = document.getElementById('chatLog');
      const msg = input.value.trim();
      if (!msg) return;

      log.innerHTML += `

<strong>Tu:</strong> ${msg}`;
      input.value = '';
      log.scrollTop = log.scrollHeight;

      try {
        const res = await ApiClient.post('/tutor/perguntar', { mensagem: msg });
        log.innerHTML += `

<strong>Tutor IA:</strong> ${res.data.resposta}`;
      } catch (err) {
        log.innerHTML += `

<strong>Erro:</strong> ${err.message}`;
      }
      log.scrollTop = log.scrollHeight;
    });
  </script>
</body>
</html>
