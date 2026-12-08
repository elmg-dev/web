<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

$alerta = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = trim($_POST['cliente_nome']);
    $servico = trim($_POST['servico']);
    $data    = $_POST['data_atendimento'];
    $hora    = $_POST['hora_atendimento'];

    // Verifica no servidor (usando o fuso America/Sao_Paulo do conexao.php) se o horário já passou
    $dataHoraEscolhida = strtotime("$data $hora");
    $agora             = time();

    if ($dataHoraEscolhida < $agora) {
        // Horário no passado: aceita apenas 'Concluído' ou 'Cancelado'
        $statusRecebido = $_POST['status'] ?? '';
        if (in_array($statusRecebido, ['Concluído', 'Cancelado'], true)) {
            $status = $statusRecebido;
        } else {
            $alerta = '<div class="alert alert-warning">Como a data/hora escolhida já passou, selecione o status como <strong>Concluído</strong> ou <strong>Cancelado</strong>.</div>';
        }
    } else {
        // Horário futuro: sempre inicia como 'Agendado'
        $status = 'Agendado';
    }

    if (empty($alerta)) {
        $stmt = $pdo->prepare("
            INSERT INTO agendamentos (cliente_nome, servico, data_atendimento, hora_atendimento, status) 
            VALUES (:cliente, :servico, :data, :hora, :status)
        ");
        $stmt->execute([
            ':cliente' => $cliente,
            ':servico' => $servico,
            ':data'    => $data,
            ':hora'    => $hora,
            ':status'  => $status
        ]);

        header("Location: index.php?msg=criado");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Agendamento - Barbearia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h4 class="fw-bold mb-4">Novo Agendamento</h4>

                    <?= $alerta ?>

                    <form method="POST" action="" id="formAgendamento">
                        <div class="mb-3">
                            <label class="form-label">Nome do Cliente</label>
                            <input type="text" name="cliente_nome" class="form-control" value="<?= htmlspecialchars($_POST['cliente_nome'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Serviço</label>
                            <select name="servico" class="form-select" required>
                                <option value="">Selecione um serviço...</option>
                                <option value="Corte de Cabelo" <?= (($_POST['servico'] ?? '') === 'Corte de Cabelo') ? 'selected' : '' ?>>Corte de Cabelo</option>
                                <option value="Barba" <?= (($_POST['servico'] ?? '') === 'Barba') ? 'selected' : '' ?>>Barba</option>
                                <option value="Corte + Barba" <?= (($_POST['servico'] ?? '') === 'Corte + Barba') ? 'selected' : '' ?>>Corte + Barba</option>
                                <option value="Sobrancelha" <?= (($_POST['servico'] ?? '') === 'Sobrancelha') ? 'selected' : '' ?>>Sobrancelha</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Data</label>
                                <input type="date" name="data_atendimento" id="data_atendimento" class="form-control" value="<?= htmlspecialchars($_POST['data_atendimento'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hora</label>
                                <input type="time" name="hora_atendimento" id="hora_atendimento" class="form-control" value="<?= htmlspecialchars($_POST['hora_atendimento'] ?? '') ?>" required>
                            </div>
                        </div>

                        <!-- Aparece automaticamente via JS se a data/hora escolhida já passou no relógio do PC -->
                        <div class="mb-4 d-none" id="blocoStatusPassado">
                            <div class="alert alert-info py-2 mb-2">
                                <small>A data/hora informada já passou. Defina o status deste registro:</small>
                            </div>
                            <label class="form-label fw-semibold">Status do Atendimento</label>
                            <select name="status" id="status_passado" class="form-select">
                                <option value="Concluído" <?= (($_POST['status'] ?? '') === 'Concluído') ? 'selected' : '' ?>>Concluído</option>
                                <option value="Cancelado" <?= (($_POST['status'] ?? '') === 'Cancelado') ? 'selected' : '' ?>>Cancelado</option>
                            </select>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
                            <button type="submit" class="btn btn-dark">Salvar Agendamento</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const inputData = document.getElementById('data_atendimento');
    const inputHora = document.getElementById('hora_atendimento');
    const blocoStatus = document.getElementById('blocoStatusPassado');
    const selectStatus = document.getElementById('status_passado');

    function verificarHorarioPassado() {
        if (!inputData.value || !inputHora.value) {
            blocoStatus.classList.add('d-none');
            selectStatus.required = false;
            return;
        }

        // Monta a data/hora escolhida no fuso local do PC do usuário
        const escolhida = new Date(`${inputData.value}T${inputHora.value}:00`);
        const agora = new Date();

        if (escolhida < agora) {
            blocoStatus.classList.remove('d-none');
            selectStatus.required = true;
        } else {
            blocoStatus.classList.add('d-none');
            selectStatus.required = false;
        }
    }

    inputData.addEventListener('change', verificarHorarioPassado);
    inputHora.addEventListener('change', verificarHorarioPassado);
    window.addEventListener('DOMContentLoaded', verificarHorarioPassado);
</script>

</body>
</html>