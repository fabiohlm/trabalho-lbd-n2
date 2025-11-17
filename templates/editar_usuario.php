<?php
require_once "../config/conexao.php";

if (!isset($_GET['id'])) {
    die("ID não informado.");
}

$id = (int) $_GET['id'];

try {
    $pdo = conectarBanco("dev1", "1234");

    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmt->bindValue(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        die("Usuário não encontrado.");
    }

} catch (PDOException $e) {
    die("Erro: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
</head>
<body>
    <h1>Editar Usuário</h1>

    <form action="../model/salvar_atualizacao.php" method="POST">
        <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required><br><br>

        <label>Sobrenome:</label><br>
        <input type="text" name="sobrenome" value="<?= htmlspecialchars($usuario['sobrenome']) ?>" required><br><br>

        <label>CPF:</label><br>
        <input type="text" name="cpf" value="<?= htmlspecialchars($usuario['cpf']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($usuario['email']) ?>" required><br><br>

        <label>Meta Financeira:</label><br>
        <input type="number" name="meta_financeira" value="<?= htmlspecialchars($usuario['meta_financeira']) ?>"><br><br>

        <label>Telefone:</label><br>
        <input type="text" name="telefone" value="<?= htmlspecialchars($usuario['telefone']) ?>"><br><br>

        <button type="submit">Salvar Alterações</button>
    </form>

    <br>
    <a href="gerenciar_usuarios.php">Voltar</a>
</body>
</html>
