<?php
require_once '../auth/verificar.php';
require_once '../config/conexao.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    // Garante que apenas agendamentos com status 'Cancelado' sejam removidos
    $stmt = $pdo->prepare("DELETE FROM agendamentos WHERE id = :id AND status = 'Cancelado'");
    $stmt->execute([':id' => $id]);

    if ($stmt->rowCount() > 0) {
        header("Location: index.php?msg=excluido");
        exit;
    } else {
        header("Location: index.php?msg=erro_excluir");
        exit;
    }
}

header("Location: index.php");
exit;