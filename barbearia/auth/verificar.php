<?php
if (!isset($_COOKIE['usuario_logado']) || empty($_COOKIE['usuario_logado'])) {
    header("Location: ../auth/login.php?erro=acesso_negado");
    exit;
}