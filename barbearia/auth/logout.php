<?php
setcookie("usuario_logado", "", time() - 3600, "/");
setcookie("usuario_nome", "", time() - 3600, "/");

header("Location: login.php");
exit;