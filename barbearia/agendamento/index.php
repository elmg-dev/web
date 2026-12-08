<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

// 1. Consulta para horários que ainda NÃO aconteceram (Status: Agendado)
// Ordenados primeiro por data e depois por hora
$stmtPendentes = $pdo->query("
    SELECT * FROM agendamentos 
    WHERE status = 'Agendado' 
    ORDER BY data_atendimento ASC, hora_atendimento ASC
");
$pendentes = $stmtPendentes->fetchAll();

// 2. Consulta para horários já finalizados (Status: Concluído ou Cancelado)
// Ordenados primeiro por data e depois por hora
$stmtHistorico = $pdo->query("
    SELECT * FROM agendamentos 
    WHERE status IN ('Concluído', 'Cancelado') 
    ORDER BY data_atendimento ASC, hora_atendimento ASC
");
$historico = $stmtHistorico->fetchAll();

$nomeUsuario = htmlspecialchars($_COOKIE['usuario_nome'] ?? 'Atendente');
$isAdmin = (isset($_COOKIE['usuario_email']) && trim($_COOKIE['usuario_email']) === 'admin@barbearia.com');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda - Barbearia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Barbearia | Agenda</a>
        <div class="d-flex align-items-center text-white gap-3">
            <small>Olá, <strong><?= $nomeUsuario ?></strong></small>
            <a href="../auth/logout.php" class="btn btn-outline-light btn-sm">Sair</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Agenda da Barbearia</h4>
        <a href="criar.php" class="btn btn-dark">+ Novo Agendamento</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] === 'criado'): ?>
            <div class="alert alert-success">Agendamento cadastrado com sucesso!</div>
        <?php elseif ($_GET['msg'] === 'atualizado'): ?>
            <div class="alert alert-info">Agendamento atualizado com sucesso!</div>
        <?php elseif ($_GET['msg'] === 'excluido'): ?>
            <div class="alert alert-secondary">Agendamento removido com sucesso!</div>
        <?php elseif ($_GET['msg'] === 'erro_excluir'): ?>
            <div class="alert alert-warning">Não foi possível excluir o agendamento.</div>
        <?php elseif ($_GET['msg'] === 'sem_permissao'): ?>
            <div class="alert alert-danger">Apenas o administrador (Barbeiro Chefe) pode editar ou excluir agendamentos.</div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- TABELA 1: PRÓXIMOS HORÁRIOS (AGENDADOS) -->
    <h5 class="fw-bold mt-4 mb-2 text-dark">Próximos Horários (A Realizar)</h5>
    <div class="card shadow-sm border-0 mb-5">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Cliente</th>
                            <th>Serviço</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Status</th>
                            <?php if ($isAdmin): ?>
                                <th class="text-end">Ações</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pendentes) === 0): ?>
                            <tr>
                                <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center py-4 text-muted">Nenhum horário agendado no momento.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pendentes as $item): ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($item['cliente_nome']) ?></td>
                                    <td><?= htmlspecialchars($item['servico']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['data_atendimento'])) ?></td>
                                    <td><?= date('H:i', strtotime($item['hora_atendimento'])) ?></td>
                                    <td><span class="badge bg-warning text-dark"><?= htmlspecialchars($item['status']) ?></span></td>
                                    
                                    <?php if ($isAdmin): ?>
                                        <td class="text-end">
                                            <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-primary btn-sm">Editar / Status</a>
                                            <a href="excluir.php?id=<?= $item['id'] ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('Deseja realmente excluir este agendamento?')">
                                               Excluir
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABELA 2: HISTÓRICO (CONCLUÍDOS / CANCELADOS) -->
    <h5 class="fw-bold mb-2 text-secondary">Histórico (Concluídos e Cancelados)</h5>
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-secondary">
                        <tr>
                            <th>Cliente</th>
                            <th>Serviço</th>
                            <th>Data</th>
                            <th>Hora</th>
                            <th>Status</th>
                            <?php if ($isAdmin): ?>
                                <th class="text-end">Ações</th>
                            <?php endif; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($historico) === 0): ?>
                            <tr>
                                <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center py-4 text-muted">Nenhum agendamento concluído ou cancelado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($historico as $item): ?>
                                <?php
                                    $badgeClass = match($item['status']) {
                                        'Concluído' => 'bg-success',
                                        'Cancelado' => 'bg-danger',
                                        default     => 'bg-secondary'
                                    };
                                ?>
                                <tr>
                                    <td class="fw-semibold"><?= htmlspecialchars($item['cliente_nome']) ?></td>
                                    <td><?= htmlspecialchars($item['servico']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($item['data_atendimento'])) ?></td>
                                    <td><?= date('H:i', strtotime($item['hora_atendimento'])) ?></td>
                                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($item['status']) ?></span></td>
                                    
                                    <?php if ($isAdmin): ?>
                                        <td class="text-end">
                                            <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-outline-primary btn-sm">Editar / Status</a>
                                            <a href="excluir.php?id=<?= $item['id'] ?>" 
                                               class="btn btn-outline-danger btn-sm"
                                               onclick="return confirm('Deseja realmente excluir este registro do histórico?')">
                                               Excluir
                                            </a>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>