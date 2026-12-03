<?php
session_start();
require_once __DIR__ . '/config/database.php';

$msg = '';
$erro = '';

require_once __DIR__ . '/includes/acoes.php';

// Exige login antes de tudo: se não estiver logado, força a tela de login
if (!$usuarioLogado) {
    $tela = 'login';
} else {
    $tela = $_GET['tela'] ?? 'home';
    // Doador não pode acessar telas administrativas
    if ($isDoador && ($tela === 'admin' || $tela === 'instituicao')) {
        $tela = 'home';
        $erro = "Doador não tem permissão de administrador.";
    }
}

$idInst     = (int)($_GET['instituicao'] ?? 0);
$idNecAg    = (int)($_GET['agendar'] ?? 0);
$idPendAdm  = (int)($_GET['pendente'] ?? 0);
$busca      = trim($_GET['busca'] ?? '');
$categoria  = trim($_GET['categoria'] ?? '');
$bairro     = trim($_GET['bairro'] ?? '');
$prioridade = trim($_GET['prioridade'] ?? '');
$buscaInst  = trim($_GET['busca_inst'] ?? '');
$bairroInst = trim($_GET['bairro_inst'] ?? '');

$necessidades = [];
$instituicoesFiltradas = [];
$pendentesAdmin = [];
$instSelecionada = null;
$necAgendar = null;
$minhasDoacoes = [];
$doacoesAgendadasInst = [];

if ($pdo && $usuarioLogado) {
    $sql = "
        SELECT n.*, i.nome AS inst_nome, i.bairro AS inst_bairro
        FROM necessidades n
        INNER JOIN instituicoes i ON i.id_instituicao = n.id_instituicao
        WHERE n.status = 'aberta' AND i.status_aprovacao = 'aprovada'
    ";
    $params = [];
    if ($busca !== '') {
        $sql .= " AND (n.item LIKE ? OR i.nome LIKE ?)";
        $params[] = "%$busca%";
        $params[] = "%$busca%";
    }
    if ($categoria !== '') {
        $sql .= " AND n.categoria = ?";
        $params[] = $categoria;
    }
    if ($bairro !== '') {
        $sql .= " AND i.bairro = ?";
        $params[] = $bairro;
    }
    if ($prioridade !== '') {
        $sql .= " AND n.prioridade = ?";
        $params[] = $prioridade;
    }
    $sql .= " ORDER BY FIELD(n.prioridade, 'Urgente', 'Alta', 'Média', 'Baixa'), n.id_necessidade ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $necessidades = $stmt->fetchAll();

    $sqlInst = "SELECT * FROM instituicoes WHERE status_aprovacao = 'aprovada'";
    $paramsInst = [];
    if ($buscaInst !== '') {
        $sqlInst .= " AND nome LIKE ?";
        $paramsInst[] = "%$buscaInst%";
    }
    if ($bairroInst !== '') {
        $sqlInst .= " AND bairro = ?";
        $paramsInst[] = $bairroInst;
    }
    $sqlInst .= " ORDER BY nome ASC";
    $stmtInst = $pdo->prepare($sqlInst);
    $stmtInst->execute($paramsInst);
    $instituicoesFiltradas = $stmtInst->fetchAll();

    $todasAprovadas = $pdo->query("SELECT * FROM instituicoes WHERE status_aprovacao = 'aprovada' ORDER BY nome")->fetchAll();
    $idVer = $idInst > 0 ? $idInst : ($todasAprovadas[0]['id_instituicao'] ?? 1);
    $stmtI = $pdo->prepare("SELECT * FROM instituicoes WHERE id_instituicao = ?");
    $stmtI->execute([$idVer]);
    $instSelecionada = $stmtI->fetch();

    if ($idNecAg > 0) {
        $stmtA = $pdo->prepare("
            SELECT n.*, i.nome AS inst_nome
            FROM necessidades n
            INNER JOIN instituicoes i ON i.id_instituicao = n.id_instituicao
            WHERE n.id_necessidade = ?
        ");
        $stmtA->execute([$idNecAg]);
        $necAgendar = $stmtA->fetch();
    }

    if ($isAdmin) {
        $pendentesAdmin = $pdo->query("SELECT * FROM instituicoes WHERE status_aprovacao = 'pendente' ORDER BY id_instituicao ASC")->fetchAll();
        if ($idPendAdm === 0 && !empty($pendentesAdmin)) {
            $idPendAdm = (int)$pendentesAdmin[0]['id_instituicao'];
        }
    }

    $minhasDoacoes = $pdo->query("
        SELECT d.*, n.item, i.nome AS inst_nome
        FROM intencoes_doacao d
        INNER JOIN necessidades n ON n.id_necessidade = d.id_necessidade
        INNER JOIN instituicoes i ON i.id_instituicao = n.id_instituicao
        ORDER BY d.id_intencao DESC
    ")->fetchAll();

    $doacoesAgendadasInst = $minhasDoacoes;
}

require_once __DIR__ . '/includes/header.php';

switch ($tela) {
    case 'login':
        require __DIR__ . '/views/login.php';
        break;
    case 'instituicoes':
        require __DIR__ . '/views/instituicoes.php';
        break;
    case 'perfil':
        require __DIR__ . '/views/perfil.php';
        break;
    case 'agendar':
        require __DIR__ . '/views/agendar.php';
        break;
    case 'instituicao':
        require __DIR__ . '/views/instituicao_painel.php';
        break;
    case 'admin':
        require __DIR__ . '/views/admin.php';
        break;
    case 'doador':
        require __DIR__ . '/views/doador.php';
        break;
    default:
        require __DIR__ . '/views/home.php';
        break;
}

require_once __DIR__ . '/includes/footer.php';
