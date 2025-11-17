<?php
require_once "../config/conexao.php";

$_SESSION['usuario'] = null;
$_SESSION['senha'] = null;
$_SESSION['id'] = null;
$_SESSION['acesso'] = null;

header("Location: ../templates")
?>