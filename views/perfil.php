<?php if ($instSelecionada): ?>
<div class="box">
  <a href="index.php?tela=home" class="btn btn-light" style="margin-bottom:12px;">← Voltar</a>
  <h2>Perfil da Instituição</h2>
  <h3><?= h($instSelecionada['nome']) ?></h3>
  <p><?= h($instSelecionada['descricao']) ?></p>
  <p><strong>Endereço:</strong> <?= h($instSelecionada['endereco']) ?></p>
  <p><strong>Horários de Recebimento:</strong> <?= h($instSelecionada['horarios_recebimento']) ?></p>
  <p><strong>Contato:</strong> <?= h($instSelecionada['contato']) ?></p>

  <h3 style="margin-top:18px;">Necessidades Abertas</h3>
  <?php foreach ($necessidades as $n):
    if ((int)$n['id_instituicao'] !== (int)$instSelecionada['id_instituicao']) continue;
    $meta = max(1, (int)$n['quantidade']);
    $rec = (int)$n['quantidade_recebida'];
    $faltaPct = max(0, round((($meta - $rec) / $meta) * 100));
  ?>
    <div class="item-lista">
      <div>
        <strong><?= h($n['item']) ?></strong> — <span class="tag <?= $n['prioridade'] === 'Urgente' ? 'tag-urgente' : '' ?>"><?= h($n['prioridade']) ?></span>
        <div>Falta <?= $faltaPct ?>% (<?= max(0, $meta - $rec) ?> de <?= $meta ?> unidades)</div>
      </div>
      <a href="index.php?tela=agendar&agendar=<?= (int)$n['id_necessidade'] ?>" class="btn">Quero Doar</a>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>
