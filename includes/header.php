<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>DoaCerto — Sprint 2</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <div class="container nav">
    <a href="index.php?tela=home" class="brand">♥ DoaCerto</a>
    <div class="links">
      <?php if ($usuarioLogado): ?>
        <a href="index.php?tela=home">Necessidades</a>
        <a href="index.php?tela=instituicoes">Instituições</a>
        <?php if ($isAdmin): ?>
          <a href="index.php?tela=admin" class="btn btn-light">Painel Administrador</a>
          <a href="index.php?tela=instituicao" class="btn btn-light">Painel Instituição</a>
        <?php else: ?>
          <a href="index.php?tela=doador" class="btn btn-light">Meu Painel (Doador)</a>
        <?php endif; ?>
        <span class="user-badge"><?= h($usuarioLogado['nome']) ?> (<?= $isAdmin ? 'Admin' : 'Doador' ?>)</span>
        <a href="index.php?sair=1" class="btn btn-red">Sair</a>
      <?php else: ?>
        <a href="index.php?tela=login" class="btn">Entrar / Cadastrar</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<div class="container">
  <?php if (!empty($erroBanco)): ?>
    <div class="erro"><?= h($erroBanco) ?></div>
  <?php endif; ?>
  <?php if (!empty($msg)): ?>
    <div class="msg"><?= h($msg) ?></div>
  <?php endif; ?>
  <?php if (!empty($erro)): ?>
    <div class="erro"><?= h($erro) ?></div>
  <?php endif; ?>
