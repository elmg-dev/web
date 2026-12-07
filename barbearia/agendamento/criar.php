<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cliente = trim($_POST['cliente_nome']);
    $servico = $_POST['servico'];
    $data    = $_POST['data_atendimento'];
    $hora    = $_POST['hora_atendimento'];

    if (!empty($cliente) && !empty($servico) && !empty($data) && !empty($hora)) {
        $stmt = $pdo->prepare("INSERT INTO agendamentos (cliente_nome, servico, data_atendimento, hora_atendimento, status) VALUES (:cliente, :servico, :data, :hora, 'Agendado')");
        $stmt->execute([
            ':cliente' => $cliente,
            ':servico' => $servico,
            ':data'    => $data,
            ':hora'    => $hora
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

                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Nome do Cliente</label>
                            <input type="text" name="cliente_nome" class="form-control" placeholder="Ex: Lucas Oliveira" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tipo de Serviço</label>
                            <select name="servico" class="form-select" required>
                                <option value="" selected disabled>Selecione um serviço...</option>
                                <option value="Corte de Cabelo">Corte de Cabelo</option>
                                <option value="Barba">Barba</option>
                                <option value="Corte + Barba">Corte + Barba</option>
                                <option value="Sobrancelha">Sobrancelha</option>
                                <option value="Acabamento / Pezinho">Acabamento / Pezinho</option>
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Data</label>
                                <input type="date" name="data_atendimento" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Hora</label>
                                <input type="time" name="hora_atendimento" class="form-control" required>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <a href="index.php" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-dark">Salvar Agendamento</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>