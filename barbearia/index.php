<?php
if (isset($_COOKIE['usuario_logado']) && !empty($_COOKIE['usuario_logado'])) {
    header("Location: agendamentos/index.php");
    exit;
}

header("Location: auth/login.php");
exit;