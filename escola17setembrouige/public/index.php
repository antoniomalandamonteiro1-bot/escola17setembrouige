<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/src/bootstrap.php';
$appConfig = require ROOT_PATH . '/config/app.php';
?>
<!DOCTYPE html>
<html lang="pt-AO">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($appConfig['name']) ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="stylesheet" href="assets/css/theme.css">
  <link rel="icon" href="assets/img/logo-colegio.jpg" type="image/jpeg">
  <script>window.APP_PUBLIC_URL = <?= json_encode($appConfig['url']) ?>;</script>
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <div style="display:flex;align-items:center;gap:12px;">
        <img src="assets/img/logo-colegio.jpg" alt="Logótipo Colégio 17 de Setembro" class="hd3-logo-img">
        <div>
          <strong style="font-size:1.05rem;display:block;">Colégio Nº 14079 — 17 de Setembro</strong>
          <small style="color:#64748b;">Uíge • Educar e Ensinar é a Nossa Missão</small>
        </div>
      </div>
      <nav style="display:flex;gap:10px;">
        <a href="auth/login.php" class="btn btn-outline">Entrar</a>
        <a href="auth/register.php" class="btn btn-primary">Criar Conta</a>
      </nav>
    </div>
  </header>

  <main class="container" style="padding-top:34px;padding-bottom:50px;">
    <section class="hd3-hero-bg">
      <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-bottom:16px;">
        <img src="assets/img/logo-colegio.jpg" alt="Emblema Colégio 17 de Setembro" style="width:76px;height:76px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 10px 24px rgba(0,0,0,0.35);background:#fff;">
        <div>
          <span style="background:rgba(255,255,255,0.2);padding:5px 14px;border-radius:999px;font-size:0.84rem;font-weight:600;display:inline-block;margin-bottom:6px;">II Ciclo do Ensino Secundário • Uíge, Angola</span>
          <div style="font-size:0.95rem;opacity:0.92;font-weight:500;">“Educar e Ensinar é a Nossa Missão”</div>
        </div>
      </div>
      <h1 style="font-size:2.25rem;margin:10px 0 12px;text-shadow:0 2px 10px rgba(0,0,0,0.35);">Estuda com Inteligência, Clareza e Resultados</h1>
      <p style="max-width:680px;opacity:0.96;margin-bottom:24px;text-shadow:0 1px 6px rgba(0,0,0,0.3);">Acede às aulas organizadas por disciplina, pratica com quizzes corrigidos na hora na escala de 0 a 20 valores e tira dúvidas 24/7 com o Tutor IA do Colégio 17 de Setembro.</p>
      <div style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="auth/login.php" class="btn" style="background:#fff;color:#1e3a8a;box-shadow:0 8px 20px rgba(0,0,0,0.25);">Aceder ao Portal do Aluno</a>
        <a href="auth/register.php" class="btn" style="background:rgba(255,255,255,0.18);color:#fff;border:1px solid rgba(255,255,255,0.55);backdrop-filter:blur(4px);">Registar Novo Estudante</a>
      </div>
    </section>

    <section class="hd3-stage" style="margin-top:36px;">
      <h2 style="margin-bottom:18px;">Recursos da Plataforma</h2>
      <div class="grid-3">
        <article class="hd3-card">
          <div class="hd3-badge-3d" style="margin-bottom:14px;">📚</div>
          <h3>Aulas Estruturadas</h3>
          <p style="color:#475569;margin-top:8px;">Conteúdos de Matemática, Física, Química, Biologia, Língua Portuguesa e Informática alinhados ao currículo.</p>
        </article>
        <article class="hd3-card">
          <div class="hd3-badge-3d" style="margin-bottom:14px;">🤖</div>
          <h3>Tutor IA Pedagógico</h3>
          <p style="color:#475569;margin-top:8px;">Explicações passo a passo, glossário integrado e orientação personalizada para preparar as provas trimestrais.</p>
        </article>
        <article class="hd3-card">
          <div class="hd3-badge-3d" style="margin-bottom:14px;">🎯</div>
          <h3>Quizzes & Progresso</h3>
          <p style="color:#475569;margin-top:8px;">Avaliações interativas com correção imediata e acompanhamento contínuo do teu desempenho.</p>
        </article>
      </div>
    </section>
  </main>
</body>
</html>
