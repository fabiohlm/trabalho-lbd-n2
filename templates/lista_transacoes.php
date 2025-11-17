<?php
require_once "../config/conexao.php";

try {
    $pdo = conectarBanco("dev1", "1234");

    // Busca todas as transações
    $stmt = $pdo->query("SELECT id_transacao, nome, valor, tipo, data FROM Transacao");
    $transacoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Erro ao buscar transações: " . $e->getMessage();
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Transações</title>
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

    <h1>Transações Registradas</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Valor (R$)</th>
                <th>Tipo</th>
                <th>Data</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($transacoes as $t): ?>
                <tr>
                    <td><?= htmlspecialchars($t['id_transacao']) ?></td>
                    <td><?= htmlspecialchars($t['nome']) ?></td>
                    <td><?= htmlspecialchars(number_format($t['valor'], 2, ',', '.')) ?></td>
                    <td>
                        <?= $t['tipo'] == 1 ? "Entrada" : "Saída" ?>
                    </td>
                    <td><?= htmlspecialchars($t['data']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h2>Escolher Transação para Atualizar ou Excluir</h2>

    <form action="../model/atualizar_ou_excluir_transacao.php" method="POST">
        <label for="id_transacao">ID da Transação:</label>
        <input type="number" name="id_transacao" id="id_transacao" required>

        <br><br>
        <input type="submit" name="acao" value="Atualizar">
        <input type="submit" name="acao" value="Excluir">
    </form>

</body>
</html>
