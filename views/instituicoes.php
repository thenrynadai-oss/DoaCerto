<div class="box">
  <h2>Pesquisar Instituições em Guarulhos</h2>
  <form method="GET" class="grid-2">
    <input type="hidden" name="tela" value="instituicoes">
    <div>
      <label>Nome ou palavra-chave</label>
      <input type="text" name="busca_inst" value="<?= h($buscaInst) ?>" placeholder="Ex.: Asilo, Casa Esperança...">
    </div>
    <div>
      <label>Bairro</label>
      <select name="bairro_inst">
        <option value="">Todos os bairros</option>
        <option value="Centro" <?= $bairroInst === 'Centro' ? 'selected' : '' ?>>Centro</option>
        <option value="Pimentas" <?= $bairroInst === 'Pimentas' ? 'selected' : '' ?>>Pimentas</option>
        <option value="Bonsucesso" <?= $bairroInst === 'Bonsucesso' ? 'selected' : '' ?>>Bonsucesso</option>
      </select>
    </div>
    <div>
      <button type="submit" class="btn">Pesquisar</button>
      <a href="index.php?tela=instituicoes" class="btn btn-light">Limpar</a>
    </div>
  </form>
</div>

<div class="box">
  <h2>Instituições Aprovadas</h2>
  <?php if (empty($instituicoesFiltradas)): ?>
    <p>Nenhuma instituição encontrada com esse filtro.</p>
  <?php else: ?>
    <div class="grid-3">
      <?php foreach ($instituicoesFiltradas as $inst): ?>
        <div class="card">
          <div>
            <span class="tag"><?= h($inst['bairro']) ?></span>
            <h3><?= h($inst['nome']) ?></h3>
            <p><?= h($inst['descricao']) ?></p>
            <p><strong>Endereço:</strong> <?= h($inst['endereco']) ?></p>
            <p><strong>Horários:</strong> <?= h($inst['horarios_recebimento']) ?></p>
          </div>
          <div class="acoes-card">
            <a href="index.php?tela=perfil&instituicao=<?= (int)$inst['id_instituicao'] ?>" class="btn">Ver Perfil</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
