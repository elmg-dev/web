<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

// Consulta ordenada por data e hora conforme exigido
$stmt = $pdo->query("SELECT * FROM agendamentos ORDER BY data_atendimento ASC, hora_atendimento ASC");
$agendamentos = $stmt->fetchAll();

$nomeUsuario = htmlspecialchars($_COOKIE['usuario_nome'] ?? 'Atendente');
$isAdmin = (isset($_COOKIE['usuario_email']) && $_COOKIE['usuario_email'] === 'admin@barbearia.com');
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

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0 fw-bold">Horários Agendados</h4>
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
            <div class="alert alert-warning">Apenas agendamentos com status <strong>Cancelado</strong> podem ser excluídos.</div>
        <?php elseif ($_GET['msg'] === 'sem_permissao'): ?>
            <div class="alert alert-danger">Apenas o administrador (Barbeiro Chefe) pode editar ou excluir agendamentos.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card shadow-sm border-0">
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
                        <?php if (count($agendamentos) === 0): ?>
                            <tr>
                                <td colspan="<?= $isAdmin ? 6 : 5 ?>" class="text-center py-4 text-muted">Nenhum agendamento encontrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($agendamentos as $item): ?>
                                <?php
                                    $badgeClass = match($item['status']) {
                                        'Agendado'  => 'bg-warning text-dark',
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
                                    <td><span class="badge <?= $badgeClass ?>"><?= $item['status'] ?></span></td>
                                    
                                    <?php if ($isAdmin): ?>
                                        <td class="text-end">
                                            <a href="editar.php?id=<?= $item['id'] ?>" class="btn btn-primary btn-sm">Editar / Status</a>
                                            
                                            <?php if ($item['status'] === 'Cancelado'): ?>
                                                <a href="excluir.php?id=<?= $item['id'] ?>" 
                                                   class="btn btn-danger btn-sm"
                                                   onclick="return confirm('Deseja realmente excluir este agendamento cancelado?')">
                                                   Excluir
                                                </a>
                                            <?php endif; ?>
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