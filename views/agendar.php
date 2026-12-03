<?php if ($necAgendar):
  $meta = max(1, (int)$necAgendar['quantidade']);
  $rec = (int)$necAgendar['quantidade_recebida'];
  $pct = min(100, round(($rec / $meta) * 100));
?>
<div class="box">
  <a href="index.php?tela=perfil&instituicao=<?= (int)$necAgendar['id_instituicao'] ?>" class="btn btn-light" style="margin-bottom:12px;">← Ver Perfil da Instituição</a>
  <h2>Agendar Doação</h2>
  <p><strong>Instituição:</strong> <?= h($necAgendar['inst_nome']) ?></p>
  <p><strong>Item:</strong> <?= h($necAgendar['item']) ?> (Prioridade: <?= h($necAgendar['prioridade']) ?> | Arrecadado: <?= $pct ?>%)</p>

  <form method="POST">
    <input type="hidden" name="acao" value="agendar_doacao">
    <input type="hidden" name="id_necessidade" value="<?= (int)$necAgendar['id_necessidade'] ?>">

    <div class="grid-2">
      <div>
        <label>Quanto deseja doar?</label>
        <input type="number" name="quantidade" min="1" value="10" required>
      </div>
      <div>
        <label>Mensagem (Opcional)</label>
        <input type="text" name="mensagem" placeholder="Ex.: Quero levar fraldas...">
      </div>
    </div>

    <h3>Agendamento de Entrega</h3>
    <div class="grid-2">
      <div>
        <label>Escolha a Data</label>
        <input type="date" name="data_entrega" value="<?= date('Y-m-d') ?>" required>
      </div>
      <div>
        <label>Escolha o Horário</label>
        <select name="horario">
          <option value="09:00 - 11:00">09:00 - 11:00</option>
          <option value="14:00 - 16:00" selected>14:00 - 16:00</option>
          <option value="16:00 - 17:00">16:00 - 17:00</option>
        </select>
      </div>
    </div>

    <a href="index.php?tela=home" class="btn btn-light">Cancelar</a>
    <button type="submit" class="btn">Confirmar Agendamento</button>
  </form>
</div>
<?php endif; ?>
