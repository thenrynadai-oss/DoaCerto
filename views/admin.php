<?php if (!$isAdmin): ?>
  <div class="box">
    <h2>Acesso Restrito ao Administrador</h2>
    <p>Você está logado como <strong>Doador</strong> e não tem permissão para acessar a página de Administrador.</p>
    <a href="index.php?tela=home" class="btn">Voltar para Necessidades</a>
  </div>
<?php else: ?>
<div class="box">
  <h2>Painel do Administrador (Aprovação de Instituições)</h2>
  <div class="grid-2">
    <div>
      <h3>Solicitações Pendentes</h3>
      <?php if (empty($pendentesAdmin)): ?>
        <p>Não há solicitações pendentes no momento.</p>
      <?php else: ?>
        <?php foreach ($pendentesAdmin as $p): ?>
          <div class="item-lista">
            <div>
              <strong><?= h($p['nome']) ?></strong> - <?= h($p['bairro']) ?><br>
              <small>Envio: <?= h($p['data_envio']) ?></small>
            </div>
            <a href="index.php?tela=admin&pendente=<?= (int)$p['id_instituicao'] ?>" class="btn btn-light">Ver</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div>
      <h3>Detalhes da Solicitação</h3>
      <?php
      $detalhe = null;
      foreach ($pendentesAdmin as $p) {
          if ((int)$p['id_instituicao'] === $idPendAdm) { $detalhe = $p; break; }
      }
      if (!$detalhe && !empty($pendentesAdmin)) { $detalhe = $pendentesAdmin[0]; }
      ?>
      <?php if ($detalhe): ?>
        <div class="card">
          <h4><?= h($detalhe['nome']) ?></h4>
          <p><strong>CNPJ:</strong> <?= h($detalhe['cnpj']) ?></p>
          <p><strong>Endereço:</strong> <?= h($detalhe['endereco']) ?></p>
          <p><strong>Responsável:</strong> <?= h($detalhe['responsavel']) ?></p>
          <p><strong>Contato:</strong> <?= h($detalhe['contato']) ?></p>
          <p><strong>E-mail:</strong> <?= h($detalhe['email']) ?></p>
          <p><strong>Horários:</strong> <?= h($detalhe['horarios_recebimento']) ?></p>
          <p><strong>Descrição:</strong> <?= h($detalhe['descricao']) ?></p>
          <div class="acoes-card">
            <form method="POST" style="margin:0;">
              <input type="hidden" name="acao" value="recusar_instituicao">
              <input type="hidden" name="id_instituicao" value="<?= (int)$detalhe['id_instituicao'] ?>">
              <button type="submit" class="btn btn-red">Recusar Cadastro</button>
            </form>
            <form method="POST" style="margin:0;">
              <input type="hidden" name="acao" value="aprovar_instituicao">
              <input type="hidden" name="id_instituicao" value="<?= (int)$detalhe['id_instituicao'] ?>">
              <button type="submit" class="btn">Aprovar Cadastro</button>
            </form>
          </div>
        </div>
      <?php else: ?>
        <p>Nenhuma solicitação selecionada.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php endif; ?>
