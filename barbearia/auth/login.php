<?php
require_once '../config/conexao.php';

if (isset($_COOKIE['usuario_logado']) && !empty($_COOKIE['usuario_logado'])) {
    header("Location: ../agendamento/index.php");
    exit;
}

$alerta = '';

if (isset($_GET['sucesso']) && $_GET['sucesso'] === 'cadastrado') {
    $alerta = '<div class="alert alert-success">Cadastro realizado! Faça login para continuar.</div>';
}
if (isset($_GET['erro']) && $_GET['erro'] === 'acesso_negado') {
    $alerta = '<div class="alert alert-warning">Faça login para acessar a agenda.</div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    $stmt = $pdo->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha, $usuario['senha'])) {
        $expiracao = time() + 7200;
        setcookie("usuario_logado", $usuario['id'], $expiracao, "/");
        setcookie("usuario_nome", $usuario['nome'], $expiracao, "/");
        setcookie("usuario_email", $usuario['email'], $expiracao, "/");

        header("Location: ../agendamento/index.php");
        exit;
    } else {
        $alerta = '<div class="alert alert-danger">E-mail ou senha inválidos.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Barbearia</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="text-center mb-4 fw-bold">Acesso Restrito</h4>
                        
                        <?= $alerta ?>

                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">E-mail</label>
                                <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Senha</label>
                                <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100">Entrar</button>
                        </form>

                        <div class="text-center mt-3">
                            <small>Não tem acesso? <a href="registro.php" class="text-decoration-none">Cadastre-se</a></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>