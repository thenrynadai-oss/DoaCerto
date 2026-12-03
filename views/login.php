<div class="box" style="margin-bottom:18px;">
  <h2>Bem-vindo ao DoaCerto</h2>
  <p>Faça login para acessar o sistema. Contas de teste (senha: <strong>123456</strong>): Doador <strong>doador@doacerto.org</strong> ou Administrador <strong>admin@doacerto.org</strong>.</p>
</div>

<div class="grid-2">
  <div class="box">
    <h2>Entrar no Sistema</h2>
    <form method="POST">
      <input type="hidden" name="acao" value="login">
      <label>Tipo de Conta</label>
      <select name="tipo">
        <option value="doador">Doador</option>
        <option value="admin">Administrador</option>
      </select>
      <label>E-mail</label>
      <input type="email" name="email" required placeholder="seu@email.com">
      <label>Senha</label>
      <input type="password" name="senha" required placeholder="123456">
      <button type="submit" class="btn">Entrar</button>
    </form>
  </div>

  <div class="box">
    <h2>Cadastrar Doador</h2>
    <p>Crie sua conta de doador para agendar e acompanhar suas doações.</p>
    <form method="POST">
      <input type="hidden" name="acao" value="cadastrar_doador">
      <label>Nome Completo</label>
      <input type="text" name="nome" required placeholder="Seu nome">
      <label>E-mail</label>
      <input type="email" name="email" required placeholder="seu@email.com">
      <label>Bairro em Guarulhos</label>
      <input type="text" name="bairro" value="Centro">
      <label>Senha</label>
      <input type="password" name="senha" value="123456">
      <button type="submit" class="btn">Cadastrar</button>
    </form>
  </div>
</div>
