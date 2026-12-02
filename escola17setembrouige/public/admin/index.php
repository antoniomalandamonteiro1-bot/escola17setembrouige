<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use App\Core\Auth;
use App\Core\Database;

$user = Auth::user();
if (!$user || $user['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$pdo = Database::getConnection();
$totUsers = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$totDisc = (int) $pdo->query('SELECT COUNT(*) FROM disciplinas')->fetchColumn();
$totAulas = (int) $pdo->query('SELECT COUNT(*) FROM aulas')->fetchAll() ? count($pdo->query('SELECT id FROM aulas')->fetchAll()) : 0;
$usuarios = $pdo->query('SELECT id, nome, email, role, ativo, created_at FROM users ORDER BY id ASC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <title>Administração - Colégio 17 de Setembro</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="icon" href="../assets/img/logo-colegio.jpg" type="image/jpeg">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <strong>Administração • Colégio 17 de Setembro</strong>
      <a href="../auth/logout.php" class="btn btn-primary">Sair</a>
    </div>
  </header>
  <main class="container hd3-stage" style="padding:30px 20px;">
    <div class="grid-3" style="margin-bottom:28px;">
      <div class="hd3-card"><h3>Utilizadores</h3><p style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $totUsers ?></p></div>
      <div class="hd3-card"><h3>Disciplinas</h3><p style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $totDisc ?></p></div>
      <div class="hd3-card"><h3>Aulas Ativas</h3><p style="font-size:2rem;font-weight:700;color:var(--primary);"><?= $totAulas ?></p></div>
    </div>

    <div class="hd3-card">
      <h2 style="margin-bottom:14px;">Utilizadores Registados</h2>
      <table style="width:100%;border-collapse:collapse;text-align:left;">
        <thead>
          <tr style="border-bottom:2px solid #e2e8f0;">
            <th style="padding:10px;">ID</th>
            <th style="padding:10px;">Nome</th>
            <th style="padding:10px;">E-mail</th>
            <th style="padding:10px;">Perfil</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($usuarios as $u): ?>
            <tr style="border-bottom:1px solid #e2e8f0;">
              <td style="padding:10px;"><?= (int) $u['id'] ?></td>
              <td style="padding:10px;"><?= htmlspecialchars($u['nome']) ?></td>
              <td style="padding:10px;"><?= htmlspecialchars($u['email']) ?></td>
              <td style="padding:10px;"><strong><?= htmlspecialchars(strtoupper($u['role'])) ?></strong></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </main>
</body>
</html>
