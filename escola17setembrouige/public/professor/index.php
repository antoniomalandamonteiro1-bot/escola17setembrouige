<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/src/bootstrap.php';

use App\Core\Auth;
use App\Core\Database;

$user = Auth::user();
if (!$user || !in_array($user['role'], ['professor', 'admin'], true)) {
    header('Location: ../auth/login.php');
    exit;
}

$pdo = Database::getConnection();
$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['titulo'])) {
    $stmt = $pdo->prepare('INSERT INTO aulas (disciplina_id, professor_id, titulo, resumo, conteudo, duracao_min) VALUES (:did, :pid, :tit, :res, :cont, :dur)');
    $stmt->execute([
        'did' => (int) $_POST['disciplina_id'],
        'pid' => (int) $user['id'],
        'tit' => trim((string) $_POST['titulo']),
        'res' => trim((string) $_POST['resumo']),
        'cont' => trim((string) $_POST['conteudo']),
        'dur' => (int) ($_POST['duracao_min'] ?? 30),
    ]);
    $msg = 'Nova aula publicada com sucesso!';
}

$disciplinas = $pdo->query('SELECT * FROM disciplinas ORDER BY nome ASC')->fetchAll();
$aulas = $pdo->query('SELECT a.*, d.nome AS disciplina_nome FROM aulas a JOIN disciplinas d ON d.id = a.disciplina_id ORDER BY a.id DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <title>Painel do Professor - Colégio 17 de Setembro</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/theme.css">
  <link rel="icon" href="../assets/img/logo-colegio.jpg" type="image/jpeg">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <strong>Área Docente • <?= htmlspecialchars($user['nome']) ?></strong>
      <a href="../auth/logout.php" class="btn btn-primary">Sair</a>
    </div>
  </header>
  <main class="container hd3-stage" style="padding:30px 20px;">
    <?php if ($msg): ?><div class="alert alert-success"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <div class="hd3-card" style="margin-bottom:28px;">
      <h2>Publicar Nova Aula</h2>
      <form method="POST" style="margin-top:14px;">
        <div class="form-group">
          <label>Disciplina</label>
          <select name="disciplina_id" class="form-control">
            <?php foreach ($disciplinas as $d): ?>
              <option value="<?= (int) $d['id'] ?>"><?= htmlspecialchars($d['nome']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Título da Aula</label><input type="text" name="titulo" class="form-control" required></div>
        <div class="form-group"><label>Resumo</label><input type="text" name="resumo" class="form-control" required></div>
        <div class="form-group"><label>Conteúdo da Aula (HTML ou Texto)</label><textarea name="conteudo" rows="4" class="form-control" required></textarea></div>
        <button type="submit" class="btn btn-primary">Publicar Aula</button>
      </form>
    </div>

    <h2>Aulas Publicadas (<?= count($aulas) ?>)</h2>
    <div class="grid-3" style="margin-top:14px;">
      <?php foreach ($aulas as $a): ?>
        <div class="hd3-card">
          <small style="color:var(--primary);font-weight:700;"><?= htmlspecialchars($a['disciplina_nome']) ?></small>
          <h3><?= htmlspecialchars($a['titulo']) ?></h3>
          <p style="color:#475569;font-size:0.9rem;"><?= htmlspecialchars((string) $a['resumo']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</body>
</html>
