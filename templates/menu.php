<?php
session_start();

// Simulação de acesso para teste:
// $_SESSION['acesso'] = 1; // Somente leitura
// $_SESSION['acesso'] = 2; // Acesso total

$acesso = $_SESSION['acesso'] ?? null;
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu</title>
</head>
<body>
    <h1>Menu</h1>

    <?php if ($acesso == 2): ?>
        <div><a href="cadastro_usuario.php">Cadastrar Usuário</a></div>
        <div><a href="cadastro_transacoes.php">Cadastrar Transação</a></div>
    <?php endif; ?>

    <?php if ($acesso == 1 || $acesso == 2): ?>
        <div><a href="lista_transacoes.php">Consultar Carteira</a></div>
        <div><a href="lista_usuarios.php">Consultar Usuários</a></div>
    <?php endif; ?>

    <div><a href="../model/logout.php">Fazer Logout</a></div>
</body>
</html>