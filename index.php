<?php
$games = [
    ['title' => 'Bomberman', 'path' => 'games/bomberman/'],
    ['title' => 'Arkanoid', 'path' => 'games/arkanoid/'],
    ['title' => 'Pac-Man', 'path' => 'games/pacman/'],
    ['title' => 'Ping Pong', 'path' => 'games/pinpong/'],
    ['title' => 'Batalla naval', 'path' => 'games/seabattle/'],
    ['title' => 'Sudoku', 'path' => 'games/sudoku/'],
    ['title' => 'Flappy Bird', 'path' => 'games/flappy/'],
    ['title' => 'Road Fighter', 'path' => 'games/road_fighter/'],
    ['title' => 'Memorama', 'path' => 'games/memorama/'],
    ['title' => 'Tres en raya', 'path' => 'games/tic-tac-toe/'],
    ['title' => 'Shooter', 'path' => 'games/shooter/'],
];
?><!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PHP Games</title>
  <style>
    :root{color-scheme:dark;--bg:#0b1020;--card:#151d32;--muted:#a8b3c9;--accent:#74e0c1}
    *{box-sizing:border-box}body{margin:0;font:16px system-ui,sans-serif;background:radial-gradient(circle at top,#1b2a48,var(--bg) 55%);color:#eef4ff;min-height:100vh}
    main{max-width:1100px;margin:auto;padding:56px 24px}header{margin-bottom:32px}h1{font-size:clamp(2rem,5vw,3.4rem);margin:0 0 8px}p{color:var(--muted)}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px}
    a.card{display:block;text-decoration:none;color:inherit;background:var(--card);border:1px solid #2a3652;border-radius:16px;padding:22px;transition:.2s}
    a.card:hover{transform:translateY(-4px);border-color:var(--accent)}.emoji{font-size:2rem}.card h2{margin:10px 0 4px;font-size:1.15rem}.card span{color:var(--accent);font-size:.9rem}
    footer{margin-top:32px;color:var(--muted);font-size:.9rem}
  </style>
</head>
<body><main>
  <header><h1>🎮 PHP Games</h1><p>Una colección de juegos web independientes.</p></header>
  <section class="grid">
    <?php foreach ($games as $game): ?>
      <a class="card" href="<?= htmlspecialchars($game['path'], ENT_QUOTES, 'UTF-8') ?>">
        <div class="emoji">🕹️</div><h2><?= htmlspecialchars($game['title'], ENT_QUOTES, 'UTF-8') ?></h2><span>Abrir proyecto →</span>
      </a>
    <?php endforeach; ?>
  </section>
  <footer>11 proyectos PHP independientes · Código y recursos originales</footer>
</main></body></html>
