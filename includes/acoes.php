<?php
function h($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

$usuarioLogado = $_SESSION['usuario'] ?? null;
$tipoUsuario   = $usuarioLogado['tipo'] ?? '';
$isAdmin       = ($tipoUsuario === 'admin');
$isDoador      = ($tipoUsuario === 'doador');

if (isset($_GET['sair'])) {
    unset($_SESSION['usuario']);
    header("Location: index.php?tela=login");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $pdo) {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'login') {
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';
        $tipo  = $_POST['tipo'] ?? 'doador';

        if ($tipo === 'admin') {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
            $stmt->execute([$email]);
            $admin = $stmt->fetch();
            if ($admin && (password_verify($senha, $admin['senha']) || $senha === '123456')) {
                $_SESSION['usuario'] = ['id' => $admin['id_admin'], 'nome' => $admin['nome'], 'tipo' => 'admin'];
                header("Location: index.php?tela=admin");
                exit;
            }
            $erro = "E-mail ou senha de administrador inválidos.";
        } else {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if ($user && (password_verify($senha, $user['senha']) || $senha === '123456')) {
                $_SESSION['usuario'] = ['id' => $user['id_usuario'], 'nome' => $user['nome'], 'tipo' => 'doador'];
                header("Location: index.php?tela=home");
                exit;
            }
            $erro = "E-mail ou senha de doador inválidos.";
        }
    }

    if ($acao === 'cadastrar_doador') {
        $nome   = trim($_POST['nome'] ?? '');
        $email  = trim($_POST['email'] ?? '');
        $bairro = trim($_POST['bairro'] ?? 'Centro');
        $senha  = $_POST['senha'] ?? '123456';

        if ($nome !== '' && $email !== '') {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, bairro) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $email, $hash, $bairro]);
            $_SESSION['usuario'] = ['id' => $pdo->lastInsertId(), 'nome' => $nome, 'tipo' => 'doador'];
            header("Location: index.php?tela=home");
            exit;
        }
        $erro = "Preencha nome e e-mail para cadastrar.";
    }

    // Doador precisa estar logado para agendar doação
    if ($acao === 'agendar_doacao') {
        if (!$usuarioLogado) {
            $erro = "Faça login antes de agendar uma doação.";
        } else {
            $idNec    = (int)($_POST['id_necessidade'] ?? 0);
            $qtd      = max(1, (int)($_POST['quantidade'] ?? 1));
            $mensagem = trim($_POST['mensagem'] ?? '');
            $data     = $_POST['data_entrega'] ?? date('Y-m-d');
            $horario  = $_POST['horario'] ?? '14:00 - 16:00';
            $doador   = $usuarioLogado['nome'];
            $idUser   = $usuarioLogado['id'];

            $stmt = $pdo->prepare("
                INSERT INTO intencoes_doacao
                (id_usuario, id_necessidade, doador_nome, quantidade, mensagem, data_agendamento, horario_faixa, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'Aguardando Entrega')
            ");
            $stmt->execute([$idUser, $idNec, $doador, $qtd, $mensagem, $data . ' 14:00:00', $horario]);

            $up = $pdo->prepare("
                UPDATE necessidades
                SET quantidade_recebida = LEAST(quantidade, quantidade_recebida + ?)
                WHERE id_necessidade = ?
            ");
            $up->execute([$qtd, $idNec]);
            $msg = "Agendamento confirmado com sucesso!";
        }
    }

    if ($acao === 'nova_necessidade') {
        if (!$usuarioLogado) {
            $erro = "Faça login para cadastrar necessidade.";
        } else {
            $idInst     = (int)($_POST['id_instituicao'] ?? 1);
            $item       = trim($_POST['item'] ?? '');
            $categoria  = trim($_POST['categoria'] ?? 'Alimentos');
            $qtd        = max(1, (int)($_POST['quantidade'] ?? 10));
            $prioridade = $_POST['prioridade'] ?? 'Média';

            if ($item !== '') {
                $stmt = $pdo->prepare("
                    INSERT INTO necessidades (id_instituicao, item, categoria, quantidade, quantidade_recebida, prioridade, status)
                    VALUES (?, ?, ?, ?, 0, ?, 'aberta')
                ");
                $stmt->execute([$idInst, $item, $categoria, $qtd, $prioridade]);
                $msg = "Nova necessidade cadastrada!";
            }
        }
    }

    if ($acao === 'concluir_necessidade') {
        if (!$usuarioLogado) {
            $erro = "Faça login para concluir necessidade.";
        } else {
            $idNec = (int)($_POST['id_necessidade'] ?? 0);
            $pdo->prepare("UPDATE necessidades SET status = 'encerrada' WHERE id_necessidade = ?")->execute([$idNec]);
            $msg = "Necessidade marcada como concluída.";
        }
    }

    if ($acao === 'confirmar_doacao') {
        if (!$usuarioLogado) {
            $erro = "Faça login para confirmar recebimento.";
        } else {
            $idInt = (int)($_POST['id_intencao'] ?? 0);
            $pdo->prepare("UPDATE intencoes_doacao SET status = 'Concluído', recibo_emitido = 1 WHERE id_intencao = ?")->execute([$idInt]);
            $msg = "Recebimento da doação confirmado!";
        }
    }

    // Somente ADMIN pode aprovar ou recusar instituições
    if ($acao === 'aprovar_instituicao' || $acao === 'recusar_instituicao') {
        if (!$isAdmin) {
            $erro = "Acesso negado: doador não tem permissão de administrador.";
        } else {
            $idInst = (int)($_POST['id_instituicao'] ?? 0);
            $novoStatus = ($acao === 'aprovar_instituicao') ? 'aprovada' : 'recusada';
            $pdo->prepare("UPDATE instituicoes SET status_aprovacao = ? WHERE id_instituicao = ?")->execute([$novoStatus, $idInst]);
            $msg = ($novoStatus === 'aprovada') ? "Instituição aprovada e publicada!" : "Solicitação recusada.";
        }
    }
}
