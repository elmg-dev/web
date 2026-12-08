<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

// Bloqueia acesso direto caso não seja o administrador
if (!isset($_COOKIE['usuario_email']) || $_COOKIE['usuario_email'] !== 'admin@barbearia.com') {
    header("Location: index.php?msg=sem_permissao");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM agendamentos WHERE id = :id");
$stmt->execute([':id' => $id]);
$agendamento = $stmt->fetch();

if (!$agendamento) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data   = $_POST['data_atendimento'];
    $hora   = $_POST['hora_atendimento'];
    $status = $_POST['status'];

    $update = $pdo->prepare("UPDATE agendamentos SET data_atendimento = :data, hora_atendimento = :hora, status = :status WHERE id = :id");
    $update->execute([
        ':data'   => $data,
        ':hora'   => $hora,
        ':status' => $status,
        ':id'     => $id
    ]);

    header("Location: index.php?msg=atualizado");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Agendamento - Barbearia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-1">Editar Agendamento</h4>
                    <p class="text-muted mb-4">Cliente: <strong><?= htmlspecialchars($agendamento['cliente_nome']) ?></strong> (<?= htmlspecialchars($agendamento['servico']) ?>)</p>

                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nova Data</label>
                                <input type="date" name="data_atendimento" class="form-control" value="<?= $agendamento['data_atendimento'] ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nova Hora</label>
                                <input type="time" name="hora_atendimento" class="form-control" value="<?= $agendamento['hora_atendimento'] ?>" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status do Atendimento</label>
                            <select name="status" class="form-select" required>
                                <option value="Agendado" <?= $agendamento['status'] === 'Agendado' ? 'selected' : '' ?>>Agendado</option>
                                <option value="Concluído" <?= $agendamento['status'] === 'Concluído' ? 'selected' : '' ?>>Concluído</option>
                                <option value="Cancelado" <?= $agendamento['status'] === 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
                            <button type="submit" class="btn btn-primary">Atualizar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>