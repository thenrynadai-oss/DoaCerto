<div class="box">
  <h2>Meu Painel de Doador - <?= h($usuarioLogado['nome'] ?? 'Doador') ?></h2>
  <p><strong>Doações Realizadas:</strong> <?= count($minhasDoacoes) ?> &nbsp;|&nbsp; <strong>Status Ativo:</strong> em andamento</p>

  <h3 style="margin-top:16px;">Histórico de Doações e Rastreamento</h3>
  <?php foreach ($minhasDoacoes as $i => $d): ?>
    <div class="item-lista">
      <div>
        <strong><?= ($i + 1) ?>. <?= h($d['inst_nome']) ?></strong> (<?= h($d['item']) ?>)<br>
        <span><?= (int)$d['quantidade'] ?> unidades • Entrega: <?= date('d/M H\h', strtotime($d['data_agendamento'])) ?></span>
      </div>
      <div>
        <strong><?= h($d['status']) ?></strong>
        <?php if (!empty($d['recibo_emitido'])): ?>
          <div><small>Recibo emitido / Agradecimento</small></div>
        <?php endif; ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
