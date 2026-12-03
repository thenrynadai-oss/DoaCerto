<div class="box">
  <h1>Apoie uma causa em Guarulhos</h1>
  <form method="GET">
    <input type="hidden" name="tela" value="home">
    <input type="text" name="busca" value="<?= h($busca) ?>" placeholder="Buscar item ou instituição...">

    <div class="grid-3">
      <div>
        <label>Categoria</label>
        <select name="categoria">
          <option value="">Todas</option>
          <option value="Alimentos" <?= $categoria === 'Alimentos' ? 'selected' : '' ?>>Alimentos</option>
          <option value="Roupas" <?= $categoria === 'Roupas' ? 'selected' : '' ?>>Roupas</option>
          <option value="Higiene" <?= $categoria === 'Higiene' ? 'selected' : '' ?>>Higiene</option>
        </select>
      </div>
      <div>
        <label>Bairro</label>
        <select name="bairro">
          <option value="">Todos</option>
          <option value="Centro" <?= $bairro === 'Centro' ? 'selected' : '' ?>>Centro</option>
          <option value="Pimentas" <?= $bairro === 'Pimentas' ? 'selected' : '' ?>>Pimentas</option>
          <option value="Bonsucesso" <?= $bairro === 'Bonsucesso' ? 'selected' : '' ?>>Bonsucesso</option>
        </select>
      </div>
      <div>
        <label>Prioridade</label>
        <select name="prioridade">
          <option value="">Todas</option>
          <option value="Urgente" <?= $prioridade === 'Urgente' ? 'selected' : '' ?>>Urgente</option>
          <option value="Alta" <?= $prioridade === 'Alta' ? 'selected' : '' ?>>Alta</option>
          <option value="Média" <?= $prioridade === 'Média' ? 'selected' : '' ?>>Média</option>
          <option value="Baixa" <?= $prioridade === 'Baixa' ? 'selected' : '' ?>>Baixa</option>
        </select>
      </div>
    </div>

    <button type="submit" class="btn">Buscar / Filtrar</button>
    <a href="index.php?tela=home" class="btn btn-light">Limpar</a>
  </form>
</div>

<div class="box">
  <h2>Necessidades Urgentes</h2>
  <div class="grid-3">
    <?php foreach ($necessidades as $n):
      $meta = max(1, (int)$n['quantidade']);
      $rec = (int)$n['quantidade_recebida'];
      $faltam = max(0, $meta - $rec);
      $pct = min(100, round(($rec / $meta) * 100));
    ?>
      <div class="card">
        <div>
          <span class="tag <?= $n['prioridade'] === 'Urgente' ? 'tag-urgente' : '' ?>"><?= h($n['prioridade']) ?></span>
          <h3><?= h($n['inst_nome']) ?></h3>
          <p>Bairro: <?= h($n['inst_bairro']) ?> • <?= h($n['categoria']) ?></p>
          <p><strong><?= h($n['item']) ?></strong></p>
          <div class="barra"><div class="barra-fill" style="width:<?= $pct ?>%;"></div></div>
          <p><?= $pct ?>% arrecadado • Faltam <?= $faltam ?> unidades</p>
        </div>
        <div class="acoes-card">
          <a href="index.php?tela=agendar&agendar=<?= (int)$n['id_necessidade'] ?>" class="btn">Quero Doar</a>
          <a href="index.php?tela=perfil&instituicao=<?= (int)$n['id_instituicao'] ?>" class="btn btn-light">Ver Perfil</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
