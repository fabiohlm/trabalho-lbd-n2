<?php
require_once "../config/conexao.php";

try {
    $pdo = conectarBanco("dev1", "1234");
    $stmt = $pdo->query("SELECT id, nome, sobrenome, cpf, email, meta_financeira, telefone FROM usuarios");
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erro ao buscar usuários: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Usuários</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #aaa;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #eee;
        }
        form {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <h1>Usuários Cadastrados</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Sobrenome</th>
                <th>CPF</th>
                <th>Email</th>
                <th>Meta Financeira</th>
                <th>Telefone</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario['id']) ?></td>
                    <td><?= htmlspecialchars($usuario['nome']) ?></td>
                    <td><?= htmlspecialchars($usuario['sobrenome']) ?></td>
                    <td><?= htmlspecialchars($usuario['cpf']) ?></td>
                    <td><?= htmlspecialchars($usuario['email']) ?></td>
                    <td><?= htmlspecialchars($usuario['meta_financeira']) ?></td>
                    <td><?= htmlspecialchars($usuario['telefone']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Escolher Usuário para Atualizar ou Excluir</h2>
    <form action="../model/atualizar_ou_excluir.php" method="POST">
        <label for="id">ID do Usuário:</label>
        <input type="number" name="id" id="id" required>

        <br><br>
        <input type="submit" name="acao" value="Atualizar">
        <input type="submit" name="acao" value="Excluir">
    </form>
</body>
</html>