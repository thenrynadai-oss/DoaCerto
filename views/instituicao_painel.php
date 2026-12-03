<?php if (!$isAdmin): ?>
  <div class="box">
    <h2>Acesso Restrito</h2>
    <p>Apenas o administrador pode gerenciar instituições e solicitações.</p>
    <a href="index.php?tela=home" class="btn">Voltar</a>
  </div>
<?php elseif ($instSelecionada): ?>
<div class="box">
  <h2>Painel: <?= h($instSelecionada['nome']) ?></h2>
  <p><strong>Endereço:</strong> <?= h($instSelecionada['endereco']) ?> | <strong>Contato:</strong> <?= h($instSelecionada['contato']) ?></p>

  <h3 style="margin-top:16px;">Necessidades Ativas — + Cadastrar Nova Necessidade</h3>
  <form method="POST" class="grid-3">
    <input type="hidden" name="acao" value="nova_necessidade">
    <input type="hidden" name="id_instituicao" value="<?= (int)$instSelecionada['id_instituicao'] ?>">
    <div>
      <label>Item</label>
      <input type="text" name="item" required placeholder="Ex.: Leite em pó">
    </div>
    <div>
      <label>Categoria</label>
      <select name="categoria">
        <option value="Alimentos">Alimentos</option>
        <option value="Higiene">Higiene</option>
        <option value="Roupas">Roupas</option>
      </select>
    </div>
    <div>
      <label>Quantidade e Prioridade</label>
      <div style="display:flex; gap:6px;">
        <input type="number" name="quantidade" value="20" min="1" style="margin-bottom:0;">
        <select name="prioridade" style="margin-bottom:0;">
          <option value="Alta">Alta</option>
          <option value="Média">Média</option>
          <option value="Urgente">Urgente</option>
        </select>
      </div>
    </div>
    <div>
      <button type="submit" class="btn">Salvar Necessidade</button>
    </div>
  </form>

  <?php foreach ($necessidades as $n):
    if ((int)$n['id_instituicao'] !== (int)$instSelecionada['id_instituicao']) continue;
  ?>
    <div class="item-lista">
      <div><strong><?= h($n['item']) ?></strong> (<?= h($n['prioridade']) ?>) — <?= (int)$n['quantidade_recebida'] ?>/<?= (int)$n['quantidade'] ?></div>
      <form method="POST" style="margin:0;">
        <input type="hidden" name="acao" value="concluir_necessidade">
        <input type="hidden" name="id_necessidade" value="<?= (int)$n['id_necessidade'] ?>">
        <button type="submit" class="btn btn-light">Concluir</button>
      </form>
    </div>
  <?php endforeach; ?>

  <h3 style="margin-top:20px;">Doações Agendadas</h3>
  <?php foreach ($doacoesAgendadasInst as $d): ?>
    <div class="item-lista">
      <div>
        <strong><?= h($d['doador_nome']) ?></strong> — <?= h($d['item']) ?> (<?= (int)$d['quantidade'] ?> un) •
        <?= date('d/M H\h', strtotime($d['data_agendamento'])) ?> • <strong><?= h($d['status']) ?></strong>
      </div>
      <?php if ($d['status'] !== 'Concluído'): ?>
        <form method="POST" style="margin:0;">
          <input type="hidden" name="acao" value="confirmar_doacao">
          <input type="hidden" name="id_intencao" value="<?= (int)$d['id_intencao'] ?>">
          <button type="submit" class="btn">Confirmar Recebimento</button>
        </form>
      <?php endif; ?>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
